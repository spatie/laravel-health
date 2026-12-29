---
title: Via WxPusher
weight: 5
---

Use WxPusher to send a personal alert when a health check reports a warning or failure. The message omits the application name, check names and diagnostic output. Check your health dashboard for details.

Get a Simple Push Token (SPT) for your recipient in WxPusher. Set `HEALTH_WXPUSHER_SPT` to that single token in your environment. It starts with `SPT_`. Treat it as a secret because anyone with it can send you messages.

Add `wxpusher` to the channels for `CheckFailedNotification` in `config/health.php`. Both settings below belong inside the outer `notifications` array. This example keeps email enabled.

```php
'notifications' => [
    // ...
    'notifications' => [
        Spatie\Health\Notifications\CheckFailedNotification::class => ['mail', 'wxpusher'],
    ],

    'wxpusher' => [
        'spt' => env('HEALTH_WXPUSHER_SPT', ''),
    ],
],
```

The channel skips sending if the token is empty. It checks the response for acceptance by the service and for the recipient. Acceptance does not guarantee delivery to the device. The [notification throttling and failure settings](/docs/laravel-health/v1/configuring-notifications/general) also apply to this channel. Throttling starts before the delivery attempt, so a rejected alert can still count towards the interval.
