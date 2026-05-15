<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class BloodRequestNotification extends Notification
{
    use Queueable;
    public $recipient;
    /**
     * Create a new notification instance.
     */
    public function __construct($recipient)
    {
        $this->recipient = $recipient;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return [ 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('New Blood Request')
            ->line('A new blood request has been made.')
            ->line('Recipient: ' . $this->recipient->name)
            ->line('Blood Type: ' . $this->recipient->blood_type)
            ->line('Quantity: ' . $this->recipient->qty_units_needed)
            ->line('Hospital: ' . $this->recipient->hospital)
            ->action('View Request', url('/recipients/' . $this->recipient->id));
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'recipient_id' => $this->recipient->id,
            'name' => $this->recipient->name,
            'blood_type' => $this->recipient->blood_type,
            'qty_units' => $this->recipient->qty_units_needed,
            'hospital' => $this->recipient->hospital,
            'status' => $this->recipient->status,
        ];
    }
}
