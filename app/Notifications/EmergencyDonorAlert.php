<?php
// app/Notifications/EmergencyDonorAlert.php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\DatabaseMessage;

class EmergencyDonorAlert extends Notification
{

    public function __construct(public string $bloodType) {}

    public function via(object $notifiable): array
    {
        $channels = ['database', 'mail'];

        // Add FCM push if the user has a device token
        if ($notifiable->fcm_token) {
            $channels[] = 'fcm';
        }

        return $channels;
    }

    // ─── In-App (database) ───────────────────────────────────────────
    public function toDatabase(object $notifiable): array
    {
        return [
            'type'       => 'emergency_donor_alert',
            'blood_type' => $this->bloodType,
            'message'    => "🚨 Emergency! {$this->bloodType} blood is urgently needed.",
            'yes_url'    => route('donor.respond', ['token' => $notifiable->response_token, 'response' => 'yes']),
            'no_url'     => route('donor.respond', ['token' => $notifiable->response_token, 'response' => 'no']),
        ];
    }

    // ─── Email ───────────────────────────────────────────────────────
    public function toMail(object $notifiable): MailMessage
    {
        $yesUrl = route('donor.respond', ['token' => $notifiable->response_token, 'response' => 'yes']);
        $noUrl  = route('donor.respond', ['token' => $notifiable->response_token, 'response' => 'no']);

        return (new MailMessage)
            ->subject("🚨 Emergency Blood Donation Request — {$this->bloodType}")
            ->view('emails.emergency-blood-request', [
                'notifiable' => $notifiable,
                'bloodType' => $this->bloodType,
                'yesUrl' => $yesUrl,
                'noUrl' => $noUrl,
            ]);
    }

    // ─── FCM Push ────────────────────────────────────────────────────
    public function toFcm(object $notifiable): array
    {
        return [
            'title' => "🚨 Emergency: {$this->bloodType} Blood Needed",
            'body'  => 'Tap to respond — your help could save a life.',
            'data'  => [
                'type'       => 'emergency_donor_alert',
                'blood_type' => $this->bloodType,
                'yes_url'    => route('donor.respond', ['token' => $notifiable->response_token, 'response' => 'yes']),
                'no_url'     => route('donor.respond', ['token' => $notifiable->response_token, 'response' => 'no']),
            ],
        ];
    }
}
