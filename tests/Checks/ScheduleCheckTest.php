<?php

use Illuminate\Support\Facades\Http;
use Spatie\Health\Checks\Checks\ScheduleCheck;
use Spatie\Health\Commands\ScheduleCheckHeartbeatCommand;
use Spatie\Health\Enums\Status;
use Spatie\Health\Facades\Health;

use function Pest\Laravel\artisan;
use function Spatie\PestPluginTestTime\testTime;

beforeEach(function () {
    $this->scheduleCheck = ScheduleCheck::new();

    Health::checks([
        ScheduleCheck::new(),
    ]);

    testTime()->freeze();
});

it('can check whether the scheduler is still running', function () {
    artisan(ScheduleCheckHeartbeatCommand::class)->assertSuccessful();

    $result = $this->scheduleCheck->run();
    expect($result->status)->toBe(Status::ok());

    testTime()->addMinute()->subSecond();
    $result = $this->scheduleCheck->run();
    expect($result->status)->toBe(Status::ok());

    testTime()->addSecond();
    $result = $this->scheduleCheck->run();
    expect($result->status)->toBe(Status::failed());
});

it('can use custom max age of the heartbeat', function () {
    $this->scheduleCheck->heartbeatMaxAgeInMinutes(2);

    artisan(ScheduleCheckHeartbeatCommand::class)->assertSuccessful();

    $result = $this->scheduleCheck->run();
    expect($result->status)->toBe(Status::ok());

    testTime()->addMinutes(2)->subSecond();
    $result = $this->scheduleCheck->run();
    expect($result->status)->toBe(Status::ok());

    testTime()->addSecond();
    $result = $this->scheduleCheck->run();
    expect($result->status)->toBe(Status::failed());
});

it('rounds minutes in failure message', function () {
    artisan(ScheduleCheckHeartbeatCommand::class)->assertSuccessful();

    testTime()->addMinutes(1)->addSeconds(5);

    $result = $this->scheduleCheck->run();

    expect($result->status)->toBe(Status::failed())
        ->and($result->notificationMessage)->toMatch('/^The last run of the schedule was more than \d+(\.\d{1,2})? minutes ago\.$/');
})->skipOnOldCarbon();

it('pings heartbeat url when configured', function () {
    Http::fake();
    config()->set('health.schedule.heartbeat_url', 'https://example.com/heartbeat');
    config()->set('health.horizon.heartbeat_method', 'POST');

    artisan(ScheduleCheckHeartbeatCommand::class)->assertSuccessful();

    $result = $this->scheduleCheck->run();
    expect($result->status)->toBe(Status::ok());

    Http::assertSent(function ($request) {
        return $request->url() === 'https://example.com/heartbeat'
            && $request->method() === 'GET';
    });
});

it('sends an empty POST heartbeat only while the schedule heartbeat is current', function (string $method) {
    Http::fake();
    config()->set('health.schedule.heartbeat_url', 'https://example.com/heartbeat');
    config()->set('health.schedule.heartbeat_method', $method);

    artisan(ScheduleCheckHeartbeatCommand::class)->assertSuccessful();

    expect($this->scheduleCheck->run()->status)->toBe(Status::ok());

    Http::assertSent(function ($request) {
        return $request->url() === 'https://example.com/heartbeat'
            && $request->method() === 'POST'
            && $request->body() === '';
    });

    testTime()->addMinutes(2);

    expect($this->scheduleCheck->run()->status)->toBe(Status::failed());

    Http::assertSentCount(1);
})->with(['POST', 'post']);

it('does not send unsupported schedule heartbeat methods', function () {
    Http::fake();
    config()->set('health.schedule.heartbeat_url', 'https://example.com/heartbeat');
    config()->set('health.schedule.heartbeat_method', 'DELETE');

    artisan(ScheduleCheckHeartbeatCommand::class)->assertSuccessful();

    expect($this->scheduleCheck->run()->status)->toBe(Status::ok());

    Http::assertNothingSent();
});

it('does not ping heartbeat url when not configured', function () {
    Http::fake();
    config()->set('health.schedule.heartbeat_url', null);

    artisan(ScheduleCheckHeartbeatCommand::class)->assertSuccessful();

    $result = $this->scheduleCheck->run();
    expect($result->status)->toBe(Status::ok());

    Http::assertNothingSent();
});
