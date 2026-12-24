# Changelog

All notable changes to `laravel-health` will be documented in this file.

## 1.44.0 - 2026-12-24

### What's changed

- Support empty POST schedule heartbeats with SCHEDULE_HEARTBEAT_METHOD=POST. GET remains the default. (#345)
- Accept lowercase GET/POST method names and reject other methods without sending a request. Stale schedule heartbeats still do not send requests.
- Keep Horizon and other pingable checks unchanged.

This minor release is based on 1.43.0 and contains only #345, its review fixes, a test isolation fix, the PHPStan baseline adjustment, and its changelog. Unrelated unreleased runtime changes on main are excluded. PHP ^8.2 and Laravel ^11.0|^12.0|^13.0 requirements are unchanged.

Thanks to @pm-consultancy for the feature.

**Full changelog:** https://github.com/spatie/laravel-health/compare/1.43.0...1.44.0

## 1.43.0 - 2026-12-21

### Added

- Allow Horizon heartbeats to use POST by setting `HORIZON_HEARTBEAT_METHOD=POST`. GET remains the default, and POST requests have an empty body.
- Document the setting and cover configured URLs, explicit URLs, lowercase methods, and unchanged scheduler heartbeat behavior.

Thanks to @pm-consultancy for [#344](https://github.com/spatie/laravel-health/pull/344).

This release is based on 1.42.3 and includes only #344, its review tests, the related PHPStan baseline update, and this changelog entry. PHP `^8.2` and Laravel `^11.0|^12.0|^13.0` requirements remain unchanged.

**Full changelog**: https://github.com/spatie/laravel-health/compare/1.42.3...1.43.0

## 1.42.3 - 2026-12-17

### Fixed

- Pass filesystem names to `df` as a single argument so disk space checks handle spaces and shell metacharacters literally. Thanks to @codemaster844 for [#342](https://github.com/spatie/laravel-health/pull/342).
- Add regression coverage for spaces, single and double quotes, shell metacharacters, and newlines.

This patch was cut from 1.42.2 and includes only #342, its regression tests, and the changelog. PHP `^8.2` and Laravel `^11.0|^12.0|^13.0` requirements remain unchanged. The release branch passed all seven PHP/Laravel test jobs, PHPStan, and styling before tagging.

**Full changelog**: https://github.com/spatie/laravel-health/compare/1.42.2...1.42.3

## 1.42.2 - 2026-12-16

### Fixed

- Keep `checkResults` a JSON array after reading and sorting stored results. Thanks to @manch1915 (Levon Oganesian) for [#340](https://github.com/spatie/laravel-health/pull/340).
- Remove an obsolete PHPStan ignore comment.

### Compatibility

This patch is based on 1.42.1 and includes only #340 and its changelog entry. PHP `^8.2` and Laravel `^11.0|^12.0|^13.0` requirements remain unchanged. Unreleased compatibility changes on main are excluded.

All seven release-branch test jobs, PHPStan, and styling checks passed before publishing.

**Full changelog**: https://github.com/spatie/laravel-health/compare/1.42.1...1.42.2

## 1.42.1 - 2026-12-15

### Fixed

- Update frontend build dependencies `cross-spawn` to 7.1.2, `yaml` to 2.9.1, and `postcss-selector-parser` to 6.1.6 to address their reported security advisories in [#341](https://github.com/spatie/laravel-health/pull/341). Thanks to @MarjovanLier.
- Fix CI cluster startup with Redis 8.12.2 by explicitly allowing the non-TLS cluster bus inside the isolated CI service network, and pin the Redis image version.

### Compatibility

This patch is based on 1.42.0 and includes only those dependency updates and the Redis CI fix. PHP `^8.2` and Laravel `^11.0|^12.0|^13.0` requirements remain unchanged. It excludes unreleased support changes and features on main. The shipped health-page stylesheet and Blade views are unchanged; rebuilding with the old and new frontend lockfiles produces identical CSS.

`npm audit` confirms that the three updated packages have no remaining reported advisories. Existing moderate advisories in the development-only `glob`/`minimatch` dependency path remain outside this patch.

**Full changelog**: https://github.com/spatie/laravel-health/compare/1.42.0...1.42.1

## 1.42.0 - 2026-11-16

### Added

- Send health check notifications to Microsoft Teams Workflows webhooks using the opt-in `teams` channel. No extra package is required.
- Include check labels, summaries, messages, and status colors in an Adaptive Card.
- Configure the webhook with `health.notifications.teams.webhook_url` or `HEALTH_TEAMS_WEBHOOK_URL`.
- Document the nested notification configuration, the required **Anyone** trigger authentication setting, and webhook URL secrecy.

Thanks to @lasselehtinen for contributing this feature in https://github.com/spatie/laravel-health/pull/338.

### Compatibility and release scope

This backward-compatible minor release is isolated from **1.41.0** on `release/1.42.0`. It includes only the Teams feature, its documentation, and tests. Existing mail and Slack channels remain unchanged. Published PHP (`^8.2`) and Laravel (`^11.0|^12.0|^13.0`) requirements and dependencies are unchanged. Unrelated unreleased support changes on `main` are excluded.

### Validation

- Full local suite: **263 tests passed** on PHP 8.4 with Laravel 12 and Laravel 13.
- PHPStan, Pint, strict Composer validation, and Composer advisory audit passed.
- Tests exercise the health command through Laravel's real notification dispatcher and assert the outgoing HTTP payload, notification throttling, warning/failure/crash colors, missing webhook behavior, and HTTP 400/429/500 failures.
- The payload and authentication guidance were checked against Microsoft's Teams Workflows documentation. A live Teams tenant/webhook was not available; receipt/rendering inside Teams was not exercised.

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.41.0...1.42.0

## 1.41.0 - 2026-11-06

### Added

- Add `ReverbCheck` to check the configured Reverb server with a signed, read-only `GET /apps/{appId}/channels` request. No event is broadcast.
- Support named Reverb broadcasting connections, Laravel's Pusher client configuration, TLS/client options, and a configurable positive timeout (default: one second).
- Return distinct configuration, connectivity, authorization, and unexpected-response failures. Validate channel listings instead of treating arbitrary successful JSON as healthy; keep raw client exceptions and response bodies out of notifications to avoid exposing credentials or signed URLs.
- Document the HTTP check's limits: Reverb validates the app ID and signature but does not independently validate the app key; this is not a browser/WebSocket handshake check.

Contributed by @HiCharly in https://github.com/spatie/laravel-health/pull/337, with response-validation, configuration, timeout, and credential-redaction regressions added during review.

### Compatibility and release scope

This backward-compatible minor release is isolated from **1.40.6** on `release/1.41.0`. It includes only the Reverb feature, its tests, documentation, and optional Pusher development dependency. Published PHP (`^8.2`) and Laravel (`^11.0|^12.0|^13.0`) requirements are unchanged; no mandatory runtime Pusher dependency is added. Applications using this check must have `pusher/pusher-php-server`, as installed by Reverb setup.

The unrelated, unreleased PHP/Laravel support changes in #335 and subsequent unrelated documentation changes on `main` are deliberately excluded. The #334 integration is tree-identical to its pre-merge `main` and introduces no additional release behavior. Composer advisory/security policy is unchanged; no advisory bypass is introduced.

### Validation

- Full local suite on PHP 8.5/Laravel 13 and PHP 8.2/Laravel 12: **253 passed** on each; PHPStan, full Pint, strict Composer validation, platform checks, and advisory audits pass.
- Real disposable Reverb 1.12 server: empty and occupied channels, wrong secret, wrong app ID, named connections, trusted/untrusted TLS, refused connection, and a slow response terminating at approximately one second despite longer application client timeouts. Verified the documented wrong-key limitation against the real server.
- Clean no-dev installation without Pusher returns a failed `Not configured` result rather than crashing.
- All four corrected-head checks, five post-merge checks, nine isolated release-branch checks, and nine tag-triggered checks passed. The release/tag matrix covers PHP 8.2–8.5 with Laravel 12 and PHP 8.3–8.5 with Laravel 13, plus PHPStan and formatting.
- Verified Packagist source/dist references and the distributed check's content hash against the exact release commit. A fresh consumer installed 1.41.0 from Packagist on PHP 8.2/Laravel 12 and connected to the real Reverb server with the optional Pusher package installed.

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.40.6...1.41.0

## 1.40.6 - 2026-11-04

### Fixed

- Add Czech translations for the standard `cs` locale while preserving the existing `cz` locale and its unchanged translation content.
- Add regressions through Laravel package translation resolution and notification mail rendering, including both locale names, fallback behavior, namespace isolation, placeholders and English controls.

Thanks to @kojdad-alt for the contribution in https://github.com/spatie/laravel-health/pull/332, with compatibility corrections and validation.

No breaking runtime or API changes. PHP/Laravel requirements, Composer advisory policy, hosted images and the fixes released in 1.40.5 remain unchanged.

### Validation

Local full suite: 220 tests / 546 assertions with MariaDB and a real Redis cluster. PHPStan, full Pint, Composer strict validation, platform checks and advisory audit pass. All eight pre-merge and nine post-merge GitHub checks passed, covering all seven supported PHP/Laravel combinations.

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.40.5...1.40.6

## 1.40.5 - 2026-11-04

Fix failAfterMinutes() when a cache store refuses to unserialize date objects.

### What changed

- Cache first-failure timestamps as ISO strings with microsecond precision, preserving exact grace deadlines and timezone-independent comparisons.
- Reset unreadable legacy cached objects once instead of crashing. Existing readable Carbon, immutable date, and string timers keep their original deadlines; recovery still clears the timer.
- Add regression coverage for Horizon, Ping, and Queue checks using real serializing array/file stores and mutable/immutable application dates.
- Correct Redis connection typing for static analysis without changing runtime memory parsing or thresholds.
- Retire upstream-EOL Laravel 11 CI jobs while retaining all seven supported PHP/Laravel combinations. Composer PHP/Laravel requirements and Composer advisory blocking are unchanged.

Based on the contribution by @BenjaminSelectUp in https://github.com/spatie/laravel-health/pull/331, with maintainer corrections and validation. No breaking runtime API changes or deployment.

### Validation

All eight pre-merge checks and all nine post-merge checks passed. Local full suite: 215 tests / 528 assertions on Laravel 12 and 13, including PHP 8.2 compatibility. Full PHPStan and Pint pass.

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.40.4...1.40.5

## 1.40.4 - 2026-10-26

Update frontend build dependencies without changing the PHP API, PHP/Laravel requirements or distributed CSS.

### What changed

- Update PostCSS, nanoid, source-map-js, brace-expansion and picomatch to versions outside the affected ranges of the 16 advisories cited in #330, by @MarjovanLier in https://github.com/spatie/laravel-health/pull/330.
- Wait for each Redis cluster node to answer PING before creating the CI test cluster, fixing a reproduced startup race while retaining all eleven PHP/Laravel matrix jobs.
- Keep the README support image on the approved Spatie-hosted URL instead of S3.

### Security scope

These Node dependencies are frontend build tooling, not packages executed by Laravel at runtime. Frozen installation succeeds and the base and updated Tailwind builds produce byte-identical CSS. No distributed asset rebuild is included.

This is not a clean audit of the entire build dependency tree: three pre-existing advisories remain in postcss-selector-parser and yaml (GHSA-w9m9-85wc-3x92, GHSA-rj75-hqrm-r3gf and GHSA-48c2-rrv3-qjmp).

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.40.3...1.40.4

## 1.40.3 - 2026-10-19

Fix Redis health checks on phpredis cluster connections by routing PING with a key. Redis errors now produce failed results instead of aborting subsequent health checks.

Includes real Redis Cluster regression coverage and corrected package-view registration for static analysis. No breaking changes or PHP/Laravel requirement changes.

### What's Changed

* Use the real cache instead of mocking the cache repository in tests by @freekmurze in https://github.com/spatie/laravel-health/pull/327
* Add Laravel 11+ scheduling example to schedule check docs by @yeganemehr in https://github.com/spatie/laravel-health/pull/329
* Make RedisCheck work on Redis Cluster (key-routed ping) and catch Throwable by @Orrison in https://github.com/spatie/laravel-health/pull/328

### New Contributors

* @yeganemehr made their first contribution in https://github.com/spatie/laravel-health/pull/329

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.40.2...1.40.3

## 1.40.2 - 2026-08-07

### What's Changed

* Add dedicated PHPStan static analysis CI job by @freekmurze in https://github.com/spatie/laravel-health/pull/321
* Allow Guzzle 8 by @ziming in https://github.com/spatie/laravel-health/pull/323
* Read backup metadata from the directory listing instead of one request per file by @grafst in https://github.com/spatie/laravel-health/pull/324

### New Contributors

* @grafst made their first contribution in https://github.com/spatie/laravel-health/pull/324

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.40.1...1.40.2

## 1.40.1 - 2026-07-22

### Fixed

- Add `static` return types to `Check::if()` and `Check::unless()` so chaining them no longer degrades to `mixed` under PHPStan (#320, fixes #319)

## 1.40.0 - 2026-05-28

### What's Changed

* Move `spatie/temporary-directory` to `require-dev` by @dylanbr in https://github.com/spatie/laravel-health/pull/315
* Use ENV variables for health notifications settings by @SebKay in https://github.com/spatie/laravel-health/pull/316

### New Contributors

* @dylanbr made their first contribution in https://github.com/spatie/laravel-health/pull/315
* @SebKay made their first contribution in https://github.com/spatie/laravel-health/pull/316

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.39.3...1.40.0

## 1.39.3 - 2026-05-13

### What's Changed

* Update packages to resolve security issues by @rebecca-canyon in https://github.com/spatie/laravel-health/pull/314

### New Contributors

* @rebecca-canyon made their first contribution in https://github.com/spatie/laravel-health/pull/314

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.39.2...1.39.3

## 1.39.2 - 2026-04-23

### What's Changed

* Remove 'health' container alias to prevent middleware name collision by @freekmurze in https://github.com/spatie/laravel-health/pull/311

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.39.1...1.39.2

## 1.39.1 - 2026-03-17

### What's Changed

* Round diffInMinutes float in failure messages by @mattiasgeniar in https://github.com/spatie/laravel-health/pull/309

### New Contributors

* @mattiasgeniar made their first contribution in https://github.com/spatie/laravel-health/pull/309

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.39.0...1.39.1

## 1.39.0 - 2026-03-01

### What's Changed

* Add `timeoutMs()` method to `PingCheck` for sub-second timeout control by @faytekin in https://github.com/spatie/laravel-health/pull/307
* Remove `laravel/slack-notification-channel` from require-dev to fix L13 CI builds in https://github.com/spatie/laravel-health/pull/308

### New Contributors

* @faytekin made their first contribution in https://github.com/spatie/laravel-health/pull/307

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.38.0...1.39.0

## 1.38.0 - 2026-02-22

Add Laravel 13.x support

## 1.37.0 - 2026-02-12

### What's Changed

* Add `failAfterMinutes` support to `QueueCheck` by @stefket in https://github.com/spatie/laravel-health/pull/305

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.36.0...1.37.0

## 1.36.0 - 2026-02-09

### What's Changed

* Fix snapshot tests broken by phpunit-snapshot-assertions 5.3.1 by @freekmurze in https://github.com/spatie/laravel-health/pull/304
* Extract `failAfterMinutes` logic into reusable `HasFailedAfter` trait / add support to HorizonCheck by @onlime in https://github.com/spatie/laravel-health/pull/303

### New Contributors

* @freekmurze made their first contribution in https://github.com/spatie/laravel-health/pull/304
* @onlime made their first contribution in https://github.com/spatie/laravel-health/pull/303

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.35.0...1.36.0

## 1.35.0 - 2026-02-01

### What's Changed

* Add `only_on_failure` option for notifications by @faustoFF in https://github.com/spatie/laravel-health/pull/301
* Add `failAfterMinutes` support to PingCheck by @faustoFF in https://github.com/spatie/laravel-health/pull/300

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.10...1.35.0

## 1.34.10 - 2025-12-22

### What's Changed

* Adding the $updated_at property to the PHPDoc of HealthCheckResultHistoryItem by @ruuddeenen in https://github.com/spatie/laravel-health/pull/299

### New Contributors

* @ruuddeenen made their first contribution in https://github.com/spatie/laravel-health/pull/299

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.9...1.34.10

## 1.34.9 - 2025-11-28

### What's Changed

* Update health.php by @Erulezz in https://github.com/spatie/laravel-health/pull/292
* fix: prevent time drift causing health checks to be skipped by @saeedhosseiinii in https://github.com/spatie/laravel-health/pull/289
* Update queue.md to Reflect Laravel 11+ Syntax by @mnurullahsaglam in https://github.com/spatie/laravel-health/pull/293
* Remove grammatically incorrect comma in registering-your-first-check.md by @rossalexander in https://github.com/spatie/laravel-health/pull/296
* add memory usage and domain health check 3rd party packages by @ziming in https://github.com/spatie/laravel-health/pull/295
* Added Symfony 8 support to all symfony/* packages. by @thecaliskan in https://github.com/spatie/laravel-health/pull/297

### New Contributors

* @mnurullahsaglam made their first contribution in https://github.com/spatie/laravel-health/pull/293
* @rossalexander made their first contribution in https://github.com/spatie/laravel-health/pull/296
* @ziming made their first contribution in https://github.com/spatie/laravel-health/pull/295
* @thecaliskan made their first contribution in https://github.com/spatie/laravel-health/pull/297

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.8...1.34.9

## 1.34.8 - 2025-10-10

### What's Changed

* Update issue template by @AlexVanderbist in https://github.com/spatie/laravel-health/pull/287
* fix: Remove int casting in QueueCheck for Carbon 3 compatibility by @saeedhosseiinii in https://github.com/spatie/laravel-health/pull/290
* Allow immutable dates for BackupsCheck by @yoeriboven in https://github.com/spatie/laravel-health/pull/291

### New Contributors

* @AlexVanderbist made their first contribution in https://github.com/spatie/laravel-health/pull/287
* @saeedhosseiinii made their first contribution in https://github.com/spatie/laravel-health/pull/290

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.7...1.34.8

## 1.34.7 - 2025-08-25

### What's Changed

* Round diffInMinutes on Carbon 3 by @trippo in https://github.com/spatie/laravel-health/pull/285

### New Contributors

* @trippo made their first contribution in https://github.com/spatie/laravel-health/pull/285

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.6...1.34.7

## 1.34.6 - 2025-08-18

### What's Changed

* Improvement: DRY DB connection related stuff on checks by @glioympas in https://github.com/spatie/laravel-health/pull/284

### New Contributors

* @glioympas made their first contribution in https://github.com/spatie/laravel-health/pull/284

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.5...1.34.6

## 1.34.5 - 2025-07-25

### What's Changed

* rename: fix Meilisearch name by @ralphjsmit in https://github.com/spatie/laravel-health/pull/282

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.4...1.34.5

## 1.34.4 - 2025-07-22

### What's Changed

* Fix method name typo by @shdehnavi in https://github.com/spatie/laravel-health/pull/281

### New Contributors

* @shdehnavi made their first contribution in https://github.com/spatie/laravel-health/pull/281

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.3...1.34.4

## 1.34.3 - 2025-06-04

### What's Changed

* Fix symfony console 7.3 deprecations on command classes by @faytekin in https://github.com/spatie/laravel-health/pull/280

### New Contributors

* @faytekin made their first contribution in https://github.com/spatie/laravel-health/pull/280

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.2...1.34.3

## 1.34.2 - 2025-05-20

### What's Changed

* Update backups.md by @marventhieme in https://github.com/spatie/laravel-health/pull/273
* Cleaned up stub and orphan hey.zip by @lasselehtinen in https://github.com/spatie/laravel-health/pull/274
* Czech translation by @hamrak in https://github.com/spatie/laravel-health/pull/277

### New Contributors

* @marventhieme made their first contribution in https://github.com/spatie/laravel-health/pull/273
* @lasselehtinen made their first contribution in https://github.com/spatie/laravel-health/pull/274
* @hamrak made their first contribution in https://github.com/spatie/laravel-health/pull/277

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.1...1.34.2

## 1.34.1 - 2025-04-17

### What's Changed

* Update link to Laravel docs latest version by @Erulezz in https://github.com/spatie/laravel-health/pull/270
* Update prune docs according to current laravel documentation by @amacado in https://github.com/spatie/laravel-health/pull/271
* Add configuration option for treating skipped checks as failures by @joaquinwojcik in https://github.com/spatie/laravel-health/pull/272

### New Contributors

* @Erulezz made their first contribution in https://github.com/spatie/laravel-health/pull/270
* @amacado made their first contribution in https://github.com/spatie/laravel-health/pull/271
* @joaquinwojcik made their first contribution in https://github.com/spatie/laravel-health/pull/272

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.34.0...1.34.1

## 1.34.0 - 2025-04-01

### What's Changed

* Fix documentation: Correct method name from ignorePackages to ignored… by @syaritech in https://github.com/spatie/laravel-health/pull/268
* Secret Token Middleware by @jakub-wizcodepl in https://github.com/spatie/laravel-health/pull/269

### New Contributors

* @syaritech made their first contribution in https://github.com/spatie/laravel-health/pull/268
* @jakub-wizcodepl made their first contribution in https://github.com/spatie/laravel-health/pull/269

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.33.0...1.34.0

## 1.33.0 - 2025-03-18

### What's Changed

* feat: custom timezones by @mateusjatenee in https://github.com/spatie/laravel-health/pull/264

### New Contributors

* @mateusjatenee made their first contribution in https://github.com/spatie/laravel-health/pull/264

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.32.5...1.33.0

## 1.32.5 - 2025-03-08

### What's Changed

* Handle nullable for notificationMessage property by @mahdimsr in https://github.com/spatie/laravel-health/pull/266

### New Contributors

* @mahdimsr made their first contribution in https://github.com/spatie/laravel-health/pull/266

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.32.4...1.32.5

## 1.32.4 - 2025-03-03

### What's Changed

* Update package to resolve security vulnerability issues by @Orrison in https://github.com/spatie/laravel-health/pull/263

### New Contributors

* @Orrison made their first contribution in https://github.com/spatie/laravel-health/pull/263

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.32.3...1.32.4

## 1.32.3 - 2025-02-24

### What's Changed

* Fixes errant reference to Health facade - should be Check facade - when creating macros for health checks by @Mrkbingham in https://github.com/spatie/laravel-health/pull/262
* Add optional pings to horizon and schedule checks by @Nicholasbell03 in https://github.com/spatie/laravel-health/pull/248

### New Contributors

* @Mrkbingham made their first contribution in https://github.com/spatie/laravel-health/pull/262
* @Nicholasbell03 made their first contribution in https://github.com/spatie/laravel-health/pull/248

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.32.2...1.32.3

## 1.32.2 - 2025-02-21

### What's Changed

* feat: support Laravel 12 by @SRWieZ in https://github.com/spatie/laravel-health/pull/258

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.32.1...1.32.2

## 1.32.1 - 2025-02-14

### What's Changed

* Update old docs link by @Joel-Jensen in https://github.com/spatie/laravel-health/pull/257
* Fix some typos and suggest improvements in via-oh-dear.md by @larshanskrause in https://github.com/spatie/laravel-health/pull/260
* Improve Bangla translation by @RatulAlMamun in https://github.com/spatie/laravel-health/pull/259

### New Contributors

* @larshanskrause made their first contribution in https://github.com/spatie/laravel-health/pull/260
* @RatulAlMamun made their first contribution in https://github.com/spatie/laravel-health/pull/259

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.32.0...1.32.1

## 1.32.0 - 2025-01-13

### What's Changed

* Fix typo in Italian translation by @Pes8 in https://github.com/spatie/laravel-health/pull/256
* Add pause and resume commands for health checks by @faustoFF in https://github.com/spatie/laravel-health/pull/255

### New Contributors

* @Pes8 made their first contribution in https://github.com/spatie/laravel-health/pull/256

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.31.0...1.32.0

## 1.31.0 - 2024-12-09

### What's Changed

* Indentation in docs by @yoeriboven in https://github.com/spatie/laravel-health/pull/245
* Update 3rd Party Checks List - Opcache check by @ultrono in https://github.com/spatie/laravel-health/pull/251
* Remove typo in crashed message by @JaZo in https://github.com/spatie/laravel-health/pull/250
* bump serializable-closure by @timoteo7 in https://github.com/spatie/laravel-health/pull/249
* Only return failure status code when results contains failures by @maartenpaauw in https://github.com/spatie/laravel-health/pull/246

### New Contributors

* @ultrono made their first contribution in https://github.com/spatie/laravel-health/pull/251
* @JaZo made their first contribution in https://github.com/spatie/laravel-health/pull/250
* @timoteo7 made their first contribution in https://github.com/spatie/laravel-health/pull/249
* @maartenpaauw made their first contribution in https://github.com/spatie/laravel-health/pull/246

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.30.1...1.31.0

## 1.30.1 - 2024-08-02

### What's Changed

* Performance optimizations for backups check by @pelmered in https://github.com/spatie/laravel-health/pull/240

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.30.0...1.30.1

## 1.30.0 - 2024-07-26

### What's Changed

* Improve redis memory usage check by @pelmered in https://github.com/spatie/laravel-health/pull/239

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.29.4...1.30.0

## 1.29.4 - 2024-07-22

### What's Changed

* Allow status code of Json results controller to be changed on failure by @rbibby in https://github.com/spatie/laravel-health/pull/232
* Add support for checking backups on filesystem disks by @pelmered in https://github.com/spatie/laravel-health/pull/237

### New Contributors

* @pelmered made their first contribution in https://github.com/spatie/laravel-health/pull/237

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.29.3...1.29.4

## 1.29.3 - 2024-07-15

### What's Changed

* fix: do not try to send notifications when they are disabled by @kolaente in https://github.com/spatie/laravel-health/pull/231

### New Contributors

* @kolaente made their first contribution in https://github.com/spatie/laravel-health/pull/231

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.29.2...1.29.3

## 1.29.2 - 2024-07-15

### What's Changed

* Fix serialization of non-closures by @Riley19280 in https://github.com/spatie/laravel-health/pull/233

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.29.1...1.29.2

## 1.29.1 - 2024-06-27

### What's Changed

* Update installation-setup.md to move schedule command to route/console by @arnebr in https://github.com/spatie/laravel-health/pull/229
* Allow checks to be serializable by @Riley19280 in https://github.com/spatie/laravel-health/pull/230

### New Contributors

* @Riley19280 made their first contribution in https://github.com/spatie/laravel-health/pull/230

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.29.0...1.29.1

## 1.29.0 - 2024-05-02

### What's Changed

* Add Latvian translation by @algins in https://github.com/spatie/laravel-health/pull/228

### New Contributors

* @algins made their first contribution in https://github.com/spatie/laravel-health/pull/228

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.28.1...1.29.0

## 1.28.1 - 2024-04-19

### What's Changed

* Fix styling and update CHANGELOG by @syofyanzuhad in https://github.com/spatie/laravel-health/pull/227

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.28.0...1.28.1

## 1.28.0 - 2024-04-08

### What's Changed

* Add running status to MeilisearchCheck by @francoism90 in https://github.com/spatie/laravel-health/pull/225

### New Contributors

* @francoism90 made their first contribution in https://github.com/spatie/laravel-health/pull/225

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.27.1...1.28.0

## 1.27.1 - 2024-04-05

### What's Changed

* Give space between the bottom card and end of page by @syofyanzuhad in https://github.com/spatie/laravel-health/pull/224

### New Contributors

* @syofyanzuhad made their first contribution in https://github.com/spatie/laravel-health/pull/224

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.27.0...1.27.1

## 1.27.0 - 2024-03-08

### What's Changed

* Laravel 11.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-health/pull/222

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.26.1...1.27.0

## 1.26.1 - 2024-02-12

### What's Changed

* Fix model connection by @wizzymore in https://github.com/spatie/laravel-health/pull/219

### New Contributors

* @wizzymore made their first contribution in https://github.com/spatie/laravel-health/pull/219

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.26.0...1.26.1

## 1.26.0 - 2024-02-05

### What's Changed

* Added the option to specify a HTTP Authentication token for the Meilisearch check by @pieterclaerhout in https://github.com/spatie/laravel-health/pull/217

### New Contributors

* @pieterclaerhout made their first contribution in https://github.com/spatie/laravel-health/pull/217

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.25.0...1.26.0

## 1.25.0 - 2024-02-03

### What's Changed

* Added Different Database Connection Support by @eusonlito in https://github.com/spatie/laravel-health/pull/216

### New Contributors

* @eusonlito made their first contribution in https://github.com/spatie/laravel-health/pull/216

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.24.1...1.25.0

## 1.24.1 - 2024-01-31

### What's Changed

* docs: add i18n pt_BR by @marcosmarcolin in https://github.com/spatie/laravel-health/pull/215

### New Contributors

* @marcosmarcolin made their first contribution in https://github.com/spatie/laravel-health/pull/215

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.24.0...1.24.1

## 1.24.0 - 2024-01-23

- add `BackupsCheck`

## 1.23.10 - 2024-01-19

### What's Changed

* Update nunomaduro/termwind to 2.0 by @yoeriboven in https://github.com/spatie/laravel-health/pull/213

### New Contributors

* @yoeriboven made their first contribution in https://github.com/spatie/laravel-health/pull/213

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.23.9...1.23.10

## 1.23.9 - 2024-01-07

### What's Changed

* only use needed properties
* Fix typos for tr lang by @sdkakcy in https://github.com/spatie/laravel-health/pull/206
* Remove unused variable by @michaelnabil230 in https://github.com/spatie/laravel-health/pull/207
* Fix Arabic language by @michaelnabil230 in https://github.com/spatie/laravel-health/pull/209
* Update composer.json to use Larastan Org by @arnebr in https://github.com/spatie/laravel-health/pull/211

### New Contributors

* @sdkakcy made their first contribution in https://github.com/spatie/laravel-health/pull/206
* @michaelnabil230 made their first contribution in https://github.com/spatie/laravel-health/pull/207
* @arnebr made their first contribution in https://github.com/spatie/laravel-health/pull/211

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.23.8...1.23.9

## 1.23.8 - 2023-12-05

### What's Changed

* Added Queue Size Check by @SRWieZ in https://github.com/spatie/laravel-health/pull/204
* Fixed the CacheCheck causing race conditions in some cases by @jonnyka in https://github.com/spatie/laravel-health/pull/205

### New Contributors

* @SRWieZ made their first contribution in https://github.com/spatie/laravel-health/pull/204
* @jonnyka made their first contribution in https://github.com/spatie/laravel-health/pull/205

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.23.7...1.23.8

## 1.23.7 - 2023-11-27

### What's Changed

* Fix getting default queue settings by @yaroslav-pohil in https://github.com/spatie/laravel-health/pull/203

### New Contributors

* @yaroslav-pohil made their first contribution in https://github.com/spatie/laravel-health/pull/203

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.23.6...1.23.7

## 1.23.6 - 2023-11-08

### What's Changed

- Mysql Connections Count is not accurate Fixes #198 by @Saifallak in https://github.com/spatie/laravel-health/pull/202

### New Contributors

- @Saifallak made their first contribution in https://github.com/spatie/laravel-health/pull/202

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.23.5...1.23.6

## 1.23.5 - 2023-11-03

### What's Changed

- Update overview.md by @ahtinurme in https://github.com/spatie/laravel-health/pull/201
- Allow declaring custom or multiple notification classes in health.php by @christosku in https://github.com/spatie/laravel-health/pull/200

### New Contributors

- @ahtinurme made their first contribution in https://github.com/spatie/laravel-health/pull/201
- @christosku made their first contribution in https://github.com/spatie/laravel-health/pull/200

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.23.4...1.23.5

## 1.23.4 - 2023-09-14

### What's Changed

- Fixed output of Ping on null by @thethunderturner in https://github.com/spatie/laravel-health/pull/194

### New Contributors

- @thethunderturner made their first contribution in https://github.com/spatie/laravel-health/pull/194

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.23.2...1.23.4

## 1.23.2 - 2023-09-11

### What's Changed

- Added Hindi transalation by @thatal in https://github.com/spatie/laravel-health/pull/192

### New Contributors

- @thatal made their first contribution in https://github.com/spatie/laravel-health/pull/192

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.23.1...1.23.2

## 1.23.0 - 2023-07-21

### What's Changed

- Make Check macroable and allow chaining callables in if() and unless() by @oprypkhantc in https://github.com/spatie/laravel-health/pull/184

### New Contributors

- @oprypkhantc made their first contribution in https://github.com/spatie/laravel-health/pull/184

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.22.7...1.23.0

## 1.22.7 - 2023-06-28

### What's Changed

- Round MySQL Database Size to Nearest Integer to Prevent Precision Loss by @mozex in https://github.com/spatie/laravel-health/pull/182

### New Contributors

- @mozex made their first contribution in https://github.com/spatie/laravel-health/pull/182

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.22.6...1.22.7

## 1.22.6 - 2023-06-06

### What's Changed

- Just a minor updated in the function type by @Enaah in https://github.com/spatie/laravel-health/pull/177
- fix(ListChecksCommand): run multiple options at once by @alexmanase in https://github.com/spatie/laravel-health/pull/178

### New Contributors

- @alexmanase made their first contribution in https://github.com/spatie/laravel-health/pull/178

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.22.5...1.22.6

## 1.22.5 - 2023-03-29

### What's Changed

- postgresql database size fix by @SUXUMI in https://github.com/spatie/laravel-health/pull/170

### New Contributors

- @SUXUMI made their first contribution in https://github.com/spatie/laravel-health/pull/170

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.22.4...1.22.5

## 1.22.4 - 2023-03-21

- do not send notification when table sizes are ok

## 1.22.3 - 2023-02-28

### What's Changed

- Update vendor name for Laravel Health Check by @rbibby in https://github.com/spatie/laravel-health/pull/161
- Fix dispatch HealthQueueJob for multiple checks by @faustoFF in https://github.com/spatie/laravel-health/pull/166

### New Contributors

- @rbibby made their first contribution in https://github.com/spatie/laravel-health/pull/161
- @faustoFF made their first contribution in https://github.com/spatie/laravel-health/pull/166

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.22.2...1.22.3

## 1.22.2 - 2023-02-15

### What's Changed

- mysql connection count fix by @maxkalahur in https://github.com/spatie/laravel-health/pull/160

### New Contributors

- @maxkalahur made their first contribution in https://github.com/spatie/laravel-health/pull/160

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.22.1...1.22.2

## 1.22.1 - 2023-02-05

### What's Changed

- Fix redis memory usage check when phpredis is used by @kirba in https://github.com/spatie/laravel-health/pull/158

### New Contributors

- @kirba made their first contribution in https://github.com/spatie/laravel-health/pull/158

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.22.0...1.22.1

## 1.22.0 - 2023-02-02

### What's Changed

- Enable dependency injection in check constructors by @dennis-koster in https://github.com/spatie/laravel-health/pull/157

### New Contributors

- @dennis-koster made their first contribution in https://github.com/spatie/laravel-health/pull/157

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.21.0...1.22.0

## 1.21.0 - 2023-02-02

- add `silence_health_queue_job` config option

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.20.1...1.21.0

## 1.20.1 - 2023-02-02

### What's Changed

- Fix `DatabaseSizeCheck` to not send notifications on passed checks by @felly in https://github.com/spatie/laravel-health/pull/156

### New Contributors

- @felly made their first contribution in https://github.com/spatie/laravel-health/pull/156

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.20.0...1.20.1

## 1.20.0 - 2023-02-01

### What's Changed

- Add redis memory usage check by @stfndamjanovic in https://github.com/spatie/laravel-health/pull/154

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.19.0...1.20.0

## 1.19.0 - 2023-01-25

### What's Changed

- Add DatabaseSizeCheck by @ralphjsmit in https://github.com/spatie/laravel-health/pull/151

### New Contributors

- @ralphjsmit made their first contribution in https://github.com/spatie/laravel-health/pull/151

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.18.3...1.19.0

## 1.18.3 - 2023-01-25

### What's Changed

- Fix empty output when running `artisan health:list --fresh` by @emiliopedrollo in https://github.com/spatie/laravel-health/pull/150

### New Contributors

- @emiliopedrollo made their first contribution in https://github.com/spatie/laravel-health/pull/150

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.18.2...1.18.3

## 1.18.2 - 2023-01-24

### What's Changed

- Laravel 10.x Compatibility by @laravel-shift in https://github.com/spatie/laravel-health/pull/152

### New Contributors

- @laravel-shift made their first contribution in https://github.com/spatie/laravel-health/pull/152

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.18.1...1.18.2

## 1.18.1 - 2023-01-06

### What's Changed

- Add support for PHP 8.2 by @kudashevs in https://github.com/spatie/laravel-health/pull/141
- Some improvements by @kudashevs in https://github.com/spatie/laravel-health/pull/140
- Add queue jobs check by @stfndamjanovic in https://github.com/spatie/laravel-health/pull/143
- Update Queue docs by @driesvints in https://github.com/spatie/laravel-health/pull/146

### New Contributors

- @kudashevs made their first contribution in https://github.com/spatie/laravel-health/pull/141
- @driesvints made their first contribution in https://github.com/spatie/laravel-health/pull/146

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.17.0...1.18.1

## 1.18.0 - 2022-12-28

### What's Changed

- Add support for PHP 8.2 by @kudashevs in https://github.com/spatie/laravel-health/pull/141
- Some improvements by @kudashevs in https://github.com/spatie/laravel-health/pull/140
- Add queue jobs check by @stfndamjanovic in https://github.com/spatie/laravel-health/pull/143

### New Contributors

- @kudashevs made their first contribution in https://github.com/spatie/laravel-health/pull/141

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.17.0...1.18.0

## 1.17.0 - 2022-12-14

### What's Changed

- Running checks conditionally by @stfndamjanovic in https://github.com/spatie/laravel-health/pull/139

### New Contributors

- @stfndamjanovic made their first contribution in https://github.com/spatie/laravel-health/pull/139

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.16.3...1.17.0

## 1.16.3 - 2022-12-02

### What's Changed

- Add Persian translation by @mohammad6006 in https://github.com/spatie/laravel-health/pull/138

### New Contributors

- @mohammad6006 made their first contribution in https://github.com/spatie/laravel-health/pull/138

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.16.2...1.16.3

## 1.16.2 - 2022-11-28

### What's Changed

- Add Slovak translation by @wamesro in https://github.com/spatie/laravel-health/pull/137

### New Contributors

- @wamesro made their first contribution in https://github.com/spatie/laravel-health/pull/137

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.16.1...1.16.2

## 1.16.1 - 2022-11-17

### What's Changed

- Minor fix fake default argument by @patrick-levesque in https://github.com/spatie/laravel-health/pull/136

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.16.0...1.16.1

## 1.16.0 - 2022-11-17

### What's Changed

- Adds the ability to fake registered checks. by @lukeraymonddowning in https://github.com/spatie/laravel-health/pull/135

### New Contributors

- @lukeraymonddowning made their first contribution in https://github.com/spatie/laravel-health/pull/135

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.15.2...1.16.0

## 1.15.2 - 2022-10-21

### What's Changed

- Alias `health` in lieu of a separate binding by @mabdullahsari in https://github.com/spatie/laravel-health/pull/129

### New Contributors

- @mabdullahsari made their first contribution in https://github.com/spatie/laravel-health/pull/129

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.15.1...1.15.2

## 1.15.1 - 2022-10-17

### What's Changed

- Add Danish translation by @prip in https://github.com/spatie/laravel-health/pull/128

### New Contributors

- @prip made their first contribution in https://github.com/spatie/laravel-health/pull/128

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.15.0...1.15.1

## 1.15.0 - 2022-10-07

### What's Changed

- Update endpoints.md by @WouterBrouwers in https://github.com/spatie/laravel-health/pull/124
- Add `retryTimes` method by @mtawil in https://github.com/spatie/laravel-health/pull/123

### New Contributors

- @WouterBrouwers made their first contribution in https://github.com/spatie/laravel-health/pull/124

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.14.6...1.15.0

## 1.14.6 - 2022-09-22

### What's Changed

- Added filesystemName to UsedDiskSpaceCheck by @davidrushton in https://github.com/spatie/laravel-health/pull/122

### New Contributors

- @davidrushton made their first contribution in https://github.com/spatie/laravel-health/pull/122

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.14.5...1.14.6

## 1.14.5 - 2022-09-13

### What's Changed

- Fix store skipped checks results by @patrick-levesque in https://github.com/spatie/laravel-health/pull/120

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.14.4...1.14.5

## 1.14.4 - 2022-09-09

Only report unique checks

## 1.14.3 - 2022-09-08

### What's Changed

- Update via-slack.md by @tomsgad in https://github.com/spatie/laravel-health/pull/116
- fix/removes a comma which should not be there by @Enaah in https://github.com/spatie/laravel-health/pull/117
- Capitalize short summary for PingCheck by @HassanZahirnia in https://github.com/spatie/laravel-health/pull/118

### New Contributors

- @tomsgad made their first contribution in https://github.com/spatie/laravel-health/pull/116
- @Enaah made their first contribution in https://github.com/spatie/laravel-health/pull/117
- @HassanZahirnia made their first contribution in https://github.com/spatie/laravel-health/pull/118

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.14.2...1.14.3

## 1.14.2 - 2022-08-31

### What's Changed

- Slack notification fix by @patrick-levesque in https://github.com/spatie/laravel-health/pull/115

### New Contributors

- @patrick-levesque made their first contribution in https://github.com/spatie/laravel-health/pull/115

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.14.1...1.14.2

## 1.14.1 - 2022-08-24

### What's Changed

- Support PHP 8.0 by @HajMo in https://github.com/spatie/laravel-health/pull/114

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.14.0...1.14.1

## 1.14.0 - 2022-08-16

- Allows you to configure the notification throttle cache key

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.13.0...1.14.0

## 1.13.0 - 2022-08-09

- add "database table size" and "database connection count" checks.

## 1.12.3 - 2022-08-03

- fix for when not all items is the meta array are scalars

## 1.12.2 - 2022-08-03

### What's Changed

- Failed Notification Cache Per Channel by @moisish in https://github.com/spatie/laravel-health/pull/107
- Missing setting $message by @gizburdt in https://github.com/spatie/laravel-health/pull/108

### New Contributors

- @gizburdt made their first contribution in https://github.com/spatie/laravel-health/pull/108

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.12.0...1.12.2

## 1.12.1 - 2022-07-29

### What's Changed

- Failed Notification Cache Per Channel by @moisish in https://github.com/spatie/laravel-health/pull/107
- Missing setting $message by @gizburdt in https://github.com/spatie/laravel-health/pull/108

### New Contributors

- @gizburdt made their first contribution in https://github.com/spatie/laravel-health/pull/108

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.12.0...1.12.1

## 1.12.0 - 2022-07-15

### What's Changed

- Minor fix docs by @Joel-Jensen in https://github.com/spatie/laravel-health/pull/105
- Added "cached services" check by @rcerljenko and @freekmurze in https://github.com/spatie/laravel-health/pull/106

### New Contributors

- @Joel-Jensen made their first contribution in https://github.com/spatie/laravel-health/pull/105

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.11.1...1.12.0

## 1.11.1 - 2022-06-30

### What's Changed

- Added translation for Bangla by @rakibdevs in https://github.com/spatie/laravel-health/pull/104

### New Contributors

- @rakibdevs made their first contribution in https://github.com/spatie/laravel-health/pull/104

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.11.0...1.11.1

## 1.11.0 - 2022-06-30

### What's Changed

- Notification Message - Add Environment Name with Application Name by @moisish in https://github.com/spatie/laravel-health/pull/103

### New Contributors

- @moisish made their first contribution in https://github.com/spatie/laravel-health/pull/103

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.10.1...1.11.0

## 1.10.1 - 2022-06-29

- make it easy to override the notification class name in the run checks command.

## 1.10.0 - 2022-06-28

### What's Changed

- Get the exception class name by @mtawil in https://github.com/spatie/laravel-health/pull/100
- Added method and headers helpers to PingCheck by @rcerljenko in https://github.com/spatie/laravel-health/pull/101

### New Contributors

- @mtawil made their first contribution in https://github.com/spatie/laravel-health/pull/100
- @rcerljenko made their first contribution in https://github.com/spatie/laravel-health/pull/101

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.9.2...1.10.0

## 1.9.2 - 2022-05-11

## What's Changed

- Don't set notification message on `ok` by default by @riasvdv in https://github.com/spatie/laravel-health/pull/96

## New Contributors

- @riasvdv made their first contribution in https://github.com/spatie/laravel-health/pull/96

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.9.1...1.9.2

## 1.9.1 - 2022-05-03

## What's Changed

- chore: exclude docs from package archive by @owenvoke in https://github.com/spatie/laravel-health/pull/95

## New Contributors

- @owenvoke made their first contribution in https://github.com/spatie/laravel-health/pull/95

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.9.0...1.9.1

## 1.9.0 - 2022-04-18

## What's Changed

- Fixing typo on Antonio Ribeiro's name. by @eduardocruz in https://github.com/spatie/laravel-health/pull/85
- Add Simple Health Check Endpoint by @abenerd in https://github.com/spatie/laravel-health/pull/89

## New Contributors

- @eduardocruz made their first contribution in https://github.com/spatie/laravel-health/pull/85

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.8.8...1.8.9

## 1.8.8 - 2022-03-14

## What's Changed

- Add indexes to Eloquent health check results table by @JackWH in https://github.com/spatie/laravel-health/pull/83

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.8.7...1.8.8

## 1.8.7 - 2022-03-09

- fix issue #77

## 1.8.6 - 2022-03-08

## What's Changed

- Add spanish translation by @josecl in https://github.com/spatie/laravel-health/pull/82

## New Contributors

- @josecl made their first contribution in https://github.com/spatie/laravel-health/pull/82

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.8.5...1.8.6

## 1.8.5 - 2022-02-21

## What's Changed

- Fix grammar in german translations by @marcreichel in https://github.com/spatie/laravel-health/pull/79

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.8.4...1.8.5

## 1.8.4 - 2022-02-21

## What's Changed

- Add German and Turkish Translations by @remzikocak in https://github.com/spatie/laravel-health/pull/78

## New Contributors

- @remzikocak made their first contribution in https://github.com/spatie/laravel-health/pull/78

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.8.3...1.8.4

## 1.8.3 - 2022-02-20

## What's Changed

- Add arabic translation by @ousid in https://github.com/spatie/laravel-health/pull/76
- Add --fail-command-on-failing-check to health:list artisan command by @eleftrik in https://github.com/spatie/laravel-health/pull/75
- Fix name of the Cache health result store parameter by @andrzejkupczyk in https://github.com/spatie/laravel-health/pull/68

## New Contributors

- @ousid made their first contribution in https://github.com/spatie/laravel-health/pull/76
- @eleftrik made their first contribution in https://github.com/spatie/laravel-health/pull/75
- @andrzejkupczyk made their first contribution in https://github.com/spatie/laravel-health/pull/68

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.8.2...1.8.3

## 1.8.2 - 2022-02-09

## What's Changed

- Fix allChecksOk and containsFailingCheck behaviour by @dominikkukacka in https://github.com/spatie/laravel-health/pull/71

## New Contributors

- @dominikkukacka made their first contribution in https://github.com/spatie/laravel-health/pull/71

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.8.1...1.8.2

## 1.8.1 - 2022-02-02

## What's Changed

- Add NL translation by @ndeblauw in https://github.com/spatie/laravel-health/pull/67

## New Contributors

- @ndeblauw made their first contribution in https://github.com/spatie/laravel-health/pull/67

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.8.0...1.8.1

## 1.8.0 - 2022-02-01

## What's Changed

- feat: Improve `health:list` cli output by @xiCO2k in https://github.com/spatie/laravel-health/pull/66

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.7.14...1.8.0

## 1.7.14 - 2022-01-26

## What's Changed

- Add Italian translation by @michele-grifa in https://github.com/spatie/laravel-health/pull/64

## New Contributors

- @michele-grifa made their first contribution in https://github.com/spatie/laravel-health/pull/64

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.7.13...1.7.14

## 1.7.13 - 2022-01-26

## What's Changed

- Add Portuguese locale by @st693ava in https://github.com/spatie/laravel-health/pull/63

## New Contributors

- @st693ava made their first contribution in https://github.com/spatie/laravel-health/pull/63

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.7.12...1.7.13

## 1.7.12 - 2022-01-26

## What's Changed

- Add Russian translation by @saundefined in https://github.com/spatie/laravel-health/pull/62

## New Contributors

- @saundefined made their first contribution in https://github.com/spatie/laravel-health/pull/62

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.7.11...1.7.12

## 1.7.11 - 2022-01-24

## What's Changed

- Grammar correction by @atoaugustyn in https://github.com/spatie/laravel-health/pull/58
- Add French translation by @lobotomised in https://github.com/spatie/laravel-health/pull/61

## New Contributors

- @atoaugustyn made their first contribution in https://github.com/spatie/laravel-health/pull/58
- @lobotomised made their first contribution in https://github.com/spatie/laravel-health/pull/61

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.7.10...1.7.11

## 1.7.10 - 2022-01-21

- add Bulgarian translation

## 1.7.9 - 2022-01-19

## What's Changed

- Added meta tags for improved (mobile) experience by @nckrtl in https://github.com/spatie/laravel-health/pull/55

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.7.8...1.7.9

## 1.7.8 - 2022-01-19

## What's Changed

- Fixed json response header by @Elnadrion in https://github.com/spatie/laravel-health/pull/53

## New Contributors

- @Elnadrion made their first contribution in https://github.com/spatie/laravel-health/pull/53

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.7.7...1.7.8

## 1.7.7 - 2022-01-18

## What's Changed

- Bugfixes RedisCheck to take the named connection by @ndberg in https://github.com/spatie/laravel-health/pull/51

## New Contributors

- @ndberg made their first contribution in https://github.com/spatie/laravel-health/pull/51

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.7.6...1.7.7

## 1.7.5 - 2021-12-25

## What's Changed

- Add Application Cache check by @michellaurent in https://github.com/spatie/laravel-health/pull/34
- Use CarbonInterface to account for CarbonImmutable by @abenerd in https://github.com/spatie/laravel-health/pull/35

## New Contributors

- @michellaurent made their first contribution in https://github.com/spatie/laravel-health/pull/34

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.7.4...1.7.5

## 1.7.4 - 2021-12-21

- improve meilisearch check

## 1.7.3 - 2021-12-21

- fix label

## 1.7.2 - 2021-12-21

- fix check label

## 1.7.1 - 2021-12-21

- fix meilisearch endpoint

## 1.7.0 - 2021-12-21

- add `MeilisearchCheck`

## 1.6.0 - 2021-12-17

## What's Changed

- Allow for PingCheck timeout customisation by @JackWH in https://github.com/spatie/laravel-health/pull/32

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.5.1...1.6.0

## 1.5.1 - 2021-12-17

## What's Changed

- Remove url encoding from start/end date in Flare check by @patrickbrouwers in https://github.com/spatie/laravel-health/pull/31

## New Contributors

- @patrickbrouwers made their first contribution in https://github.com/spatie/laravel-health/pull/31

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.5.0...1.5.1

## 1.5.0 - 2021-12-17

## What's Changed

- Add Cache Status by @ahinkle in https://github.com/spatie/laravel-health/pull/30

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.4.2...1.5.0

## 1.4.2 - 2021-12-15

## What's Changed

- fix a tiny typo by @dbakan in https://github.com/spatie/laravel-health/pull/27
- More translations support on health status page by @ahinkle in https://github.com/spatie/laravel-health/pull/24

## New Contributors

- @dbakan made their first contribution in https://github.com/spatie/laravel-health/pull/27

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.4.1...1.4.2

## 1.4.1 - 2021-12-15

## What's Changed

- Fix syntax docs on health checks by @ahinkle in https://github.com/spatie/laravel-health/pull/25
- Use the Logging Slack URL by default by @ahinkle in https://github.com/spatie/laravel-health/pull/26

## New Contributors

- @ahinkle made their first contribution in https://github.com/spatie/laravel-health/pull/25

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.4.0...1.4.1

## 1.4.0 - 2021-12-14

## What's Changed

- Add support for custom HealthCheckResultHistoryItem models by @JackWH in https://github.com/spatie/laravel-health/pull/18

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.3.4...1.4.0

## 1.3.4 - 2021-12-14

- fix output of run command

## 1.3.3 - 2021-12-14

- fix suggested command

## 1.3.2 - 2021-12-13

## What's Changed

- Fix typos in docs by @JackWH in https://github.com/spatie/laravel-health/pull/17
- Fix typos in cpu load documentation by @marcreichel in https://github.com/spatie/laravel-health/pull/19
- Remove `@ray` from view by @marcreichel in https://github.com/spatie/laravel-health/pull/20

## New Contributors

- @JackWH made their first contribution in https://github.com/spatie/laravel-health/pull/17
- @marcreichel made their first contribution in https://github.com/spatie/laravel-health/pull/19

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.3.1...1.3.2

## 1.3.1 - 2021-12-13

## What's Changed

- Update introduction.md by @RichardStyles in https://github.com/spatie/laravel-health/pull/15
- Fix incorrect class name by @vmitchell85 in https://github.com/spatie/laravel-health/pull/14
- Update used-disk-space.md by @tomhrtly in https://github.com/spatie/laravel-health/pull/13
- Fix regular expression for used disk space check output by @SamuelNitsche in https://github.com/spatie/laravel-health/pull/12

## New Contributors

- @RichardStyles made their first contribution in https://github.com/spatie/laravel-health/pull/15
- @vmitchell85 made their first contribution in https://github.com/spatie/laravel-health/pull/14
- @tomhrtly made their first contribution in https://github.com/spatie/laravel-health/pull/13
- @SamuelNitsche made their first contribution in https://github.com/spatie/laravel-health/pull/12

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.3.0...1.3.1

## 1.3.0 - 2021-12-13

## What's Changed

- Updated UI for the local results page + support for dark mode by @nckrtl in https://github.com/spatie/laravel-health/pull/11

## New Contributors

- @nckrtl made their first contribution in https://github.com/spatie/laravel-health/pull/11

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.2.1...1.3.0

## 1.2.1 - 2012-12-11

- improve CLI output

## 1.2.0 - 2021-12-07

- add `PingCheck`
- add extra exceptions around registering checks

## 1.1.0 - 2021-12-07

## What's Changed

- Use correct controller for JSON response by @tominon in https://github.com/spatie/laravel-health/pull/7
- Add factory for HealthCheckResultHistoryItem model by @abenerd in https://github.com/spatie/laravel-health/pull/9
- Simplify url generation for flare error count check by @abenerd in https://github.com/spatie/laravel-health/pull/8

## New Contributors

- @tominon made their first contribution in https://github.com/spatie/laravel-health/pull/7
- @abenerd made their first contribution in https://github.com/spatie/laravel-health/pull/9

**Full Changelog**: https://github.com/spatie/laravel-health/compare/1.0.1...1.1.0

## 1.0.1 - 2021-12-07

- fix list command

## 1.0.0 - 2021-12-07

- initial release

## 0.15.0 - 2021-12-07

- experimental release

## 0.9.2 - 2021-12-07

- experimental release

## 0.9.1 - 2021-12-06

- experimental release

## 0.9.0 - 2021-12-06

- experimental release

## 0.14.0 - 2021-12-06

- experimental release

## 0.13.0 - 2021-12-05

- experimental release

## 0.12.0 - 2021-12-04

- experimental release

## 0.11.0 - 2021-12-03

- experimental release

## 0.10.0 - 2021-11-30

- experimental release

## 0.0.8 - 2021-11-30

- experimental release

## 0.0.7 - 2021-11-27

- experimental release

## 0.0.6 - 2021-11-27

- experimental release

## 0.0.5 - 2021-11-27

- experimental release

## 0.0.4 - 2021-11-26

- experimental release

## 0.0.3 - 2021-11-26

- experimental release

## 0.0.2 - 2021-11-25

- experimental version

## 0.0.1 - 2021-11-22

- experimental release
