<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Exceptions;
use Illuminate\Support\Facades\Notification;
use Spatie\Health\Commands\PauseHealthChecksCommand;
use Spatie\Health\Commands\RunHealthChecksCommand;
use Spatie\Health\Enums\Status;
use Spatie\Health\Exceptions\CheckDidNotComplete;
use Spatie\Health\Facades\Health;
use Spatie\Health\Models\HealthCheckResultHistoryItem;
use Spatie\Health\Notifications\CheckFailedNotification;
use Spatie\Health\Tests\TestClasses\CheckWithTypeError;
use Spatie\Health\Tests\TestClasses\CrashingCheck;
use Spatie\Health\Tests\TestClasses\FakeRedisCheck;
use Spatie\Health\Tests\TestClasses\FakeUsedDiskSpaceCheck;

use function Pest\Laravel\artisan;

beforeEach(function () {
    $this->fakeDiskSpaceCheck = FakeUsedDiskSpaceCheck::new();

    Health::checks([
        $this->fakeDiskSpaceCheck,
    ]);
});

it('can store the ok results in the database', function () {
    artisan(RunHealthChecksCommand::class)->assertSuccessful();

    $historyItems = HealthCheckResultHistoryItem::get();

    expect($historyItems)
        ->toHaveCount(1)
        ->and($historyItems->first())
        ->notification_message->toBeEmpty()
        ->status->toBe(Status::ok()->value)
        ->meta->toBe(['disk_space_used_percentage' => 0]);
});

it('has an option that will not store the results in the database', function () {
    artisan('health:check --do-not-store-results')->assertSuccessful();

    $historyItems = HealthCheckResultHistoryItem::get();

    expect($historyItems)->toHaveCount(0);
});

it('will send a notification when a checks fails', function () {
    Notification::fake();

    $this->fakeDiskSpaceCheck->fakeDiskUsagePercentage(100);
    artisan(RunHealthChecksCommand::class)->assertSuccessful();

    Notification::assertSentTimes(CheckFailedNotification::class, 1);
});

it('has an option that will prevent notifications being sent', function () {
    Notification::fake();

    $this->fakeDiskSpaceCheck->fakeDiskUsagePercentage(100);
    artisan('health:check --no-notification')->assertSuccessful();

    Notification::assertSentTimes(CheckFailedNotification::class, 0);
});

it('can store the with warnings results in the database', function () {
    $this
        ->fakeDiskSpaceCheck
        ->warnWhenUsedSpaceIsAbovePercentage(50)
        ->fakeDiskUsagePercentage(51);

    artisan(RunHealthChecksCommand::class)->assertSuccessful();

    $historyItems = HealthCheckResultHistoryItem::get();

    expect($historyItems)
        ->toHaveCount(1)
        ->and($historyItems->first())
        ->notification_message->toBe('The disk is almost full (51% used).')
        ->status->toBe(Status::warning()->value)
        ->meta->toBe(['disk_space_used_percentage' => 51]);
});

it('can store the with failures results in the database', function () {
    $this
        ->fakeDiskSpaceCheck
        ->failWhenUsedSpaceIsAbovePercentage(50)
        ->fakeDiskUsagePercentage(51);

    artisan(RunHealthChecksCommand::class)->assertSuccessful();

    $historyItems = HealthCheckResultHistoryItem::get();

    expect($historyItems)
        ->toHaveCount(1)
        ->and($historyItems->first())
        ->notification_message->toBe('The disk is almost full (51% used).')
        ->status->toBe(Status::failed()->value)
        ->meta->toBe(['disk_space_used_percentage' => 51]);
});

it('will still run checks when there is a failing one', function () {
    Health::clearChecks()->checks([
        new CrashingCheck,
        new FakeUsedDiskSpaceCheck,
    ]);

    artisan(RunHealthChecksCommand::class)
        ->assertSuccessful();

    $historyItems = HealthCheckResultHistoryItem::get();

    expect($historyItems)
        ->toHaveCount(2)
        ->and($historyItems[0])
        ->status->toBe(Status::crashed()->value)
        ->and($historyItems[1])
        ->message->toBeEmpty()
        ->status->toBe(Status::ok()->value)
        ->meta->toBe(['disk_space_used_percentage' => 0]);
});

it('will still run checks when one throws an error', function () {
    Exceptions::fake();

    Health::clearChecks()->checks([
        new CheckWithTypeError,
        new FakeUsedDiskSpaceCheck,
    ]);

    artisan(RunHealthChecksCommand::class)
        ->expectsOutputToContain('This check will always throw a type error')
        ->assertSuccessful();

    $historyItems = HealthCheckResultHistoryItem::get();

    expect($historyItems)
        ->toHaveCount(2)
        ->and($historyItems[0])
        ->status->toBe(Status::crashed()->value)
        ->and($historyItems[1])
        ->status->toBe(Status::ok()->value);

    Exceptions::assertReported(
        fn (CheckDidNotComplete $exception) => $exception->getPrevious() instanceof TypeError
    );
});

it('has an option to let the command fail when a check throws an error', function () {
    Health::clearChecks()->checks([
        new CheckWithTypeError,
    ]);

    artisan('health:check --fail-command-on-failing-check')->assertFailed();
});

it('stores a redis error and continues running subsequent checks', function () {
    Health::clearChecks()->checks([
        FakeRedisCheck::new()
            ->connectionName('unavailable')
            ->replyWith(fn () => throw new ArgumentCountError('Redis ping failed')),
        FakeUsedDiskSpaceCheck::new(),
    ]);

    artisan('health:check --no-notification --fail-command-on-failing-check')->assertFailed();

    $historyItems = HealthCheckResultHistoryItem::orderBy('id')->get();

    expect($historyItems)
        ->toHaveCount(2)
        ->and($historyItems[0])
        ->status->toBe(Status::failed()->value)
        ->notification_message->toBe('An exception occurred when connecting to Redis: `Redis ping failed`')
        ->meta->toBe(['connection_name' => 'unavailable'])
        ->and($historyItems[1])
        ->status->toBe(Status::ok()->value);
});

it('has an option that will let the command fail when a check fails', function () {
    $this->fakeDiskSpaceCheck->fakeDiskUsagePercentage(0);
    artisan('health:check')->assertSuccessful();
    artisan('health:check --fail-command-on-failing-check')->assertSuccessful();

    $this->fakeDiskSpaceCheck->fakeDiskUsagePercentage(100);

    artisan('health:check')->assertSuccessful();
    artisan('health:check --fail-command-on-failing-check')->assertFailed();
});

it('does not perform checks if checks are paused', function () {
    Cache::put(PauseHealthChecksCommand::CACHE_KEY, true);

    artisan('health:check')->assertSuccessful()->expectsOutput('Checks paused');

    $historyItems = HealthCheckResultHistoryItem::get();

    expect($historyItems)->toHaveCount(0);
});

it('will send a notification when a check has warning status by default', function () {
    Notification::fake();

    $this->fakeDiskSpaceCheck
        ->warnWhenUsedSpaceIsAbovePercentage(50)
        ->fakeDiskUsagePercentage(51);

    artisan(RunHealthChecksCommand::class)->assertSuccessful();

    Notification::assertSentTimes(CheckFailedNotification::class, 1);
});

it('will not send a notification for warnings when only_on_failure is enabled', function () {
    Notification::fake();

    config()->set('health.notifications.only_on_failure', true);

    $this->fakeDiskSpaceCheck
        ->warnWhenUsedSpaceIsAbovePercentage(50)
        ->fakeDiskUsagePercentage(51);

    artisan(RunHealthChecksCommand::class)->assertSuccessful();

    Notification::assertSentTimes(CheckFailedNotification::class, 0);
});

it('will send a notification for failures when only_on_failure is enabled', function () {
    Notification::fake();

    config()->set('health.notifications.only_on_failure', true);

    $this->fakeDiskSpaceCheck
        ->failWhenUsedSpaceIsAbovePercentage(50)
        ->fakeDiskUsagePercentage(51);

    artisan(RunHealthChecksCommand::class)->assertSuccessful();

    Notification::assertSentTimes(CheckFailedNotification::class, 1);
});
