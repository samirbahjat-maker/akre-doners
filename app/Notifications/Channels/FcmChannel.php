<?php
// app/Notifications/Channels/FcmChannel.php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FcmChannel
{
    public function send(object $notifiable, Notification $notification): void
    {
        if (! method_exists($notification, 'toFcm')) return;

        $token = $notifiable->fcm_token;
        if (! $token) return;

        $payload = $notification->toFcm($notifiable);

        $response = Http::withHeaders([
            'Authorization' => 'key=' . config('services.fcm.server_key'),
            'Content-Type'  => 'application/json',
        ])->post('https://fcm.googleapis.com/fcm/send', [
            'to'           => $token,
            'notification' => [
                'title' => $payload['title'],
                'body'  => $payload['body'],
                'sound' => 'default',
                'badge' => '1',
            ],
            'data'         => $payload['data'] ?? [],
            'priority'     => 'high',
        ]);

        if (! $response->successful()) {
            Log::error('FCM send failed', [
                'user_id'  => $notifiable->id,
                'response' => $response->body(),
            ]);
        }
    }
}