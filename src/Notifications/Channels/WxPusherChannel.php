<?php

namespace Spatie\Health\Notifications\Channels;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use RuntimeException;
use stdClass;

class WxPusherChannel
{
    public function send(mixed $notifiable, Notification $notification): void
    {
        $spt = $notifiable->routeNotificationFor('wxpusher', $notification);

        if ($spt === null || $spt === '' || ! method_exists($notification, 'toWxPusher')) {
            return;
        }

        if (! is_string($spt) || ! preg_match('/\ASPT_[a-zA-Z0-9_-]+\z/', $spt)) {
            throw new InvalidArgumentException('WxPusher requires one Simple Push Token.');
        }

        try {
            $response = Http::withoutRedirecting()->timeout(10)->post('https://wxpusher.zjiecode.com/api/send/message/simple-push', [
                'spt' => $spt,
                'contentType' => 1,
                'content' => $notification->toWxPusher($notifiable),
            ]);
        } catch (ConnectionException) {
            throw new RuntimeException('Could not connect to WxPusher.');
        }

        if ($response->status() !== 200) {
            throw new RuntimeException("WxPusher returned HTTP {$response->status()}.");
        }

        // A successful request can still contain a rejected recipient.
        $result = $response->object();
        $recipients = $result->data ?? null;

        if (
            ! $this->accepted($result)
            || ! is_array($recipients)
            || count($recipients) !== 1
            || ! $this->accepted($recipients[0])
        ) {
            throw new RuntimeException('WxPusher did not confirm the notification.');
        }
    }

    private function accepted(mixed $result): bool
    {
        return $result instanceof stdClass
            && ($result->code ?? null) === 1000
            && (! property_exists($result, 'success') || $result->success === true);
    }
}
