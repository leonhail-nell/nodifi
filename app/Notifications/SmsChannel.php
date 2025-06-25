<?php

declare(strict_types=1);

namespace App\Notifications;

use App\Nodifi\SMS\SendSMS;
use App\Notifications\Data\SmsMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SmsChannel
{
    public function __construct(
        private SendSMS $sendSms,
    ) {}

    public function send(object $notifiable, Notification $notification): void
    {
        $message = $this->resolveMessage($notifiable, $notification);

        $number = $this->resolveMobileNumber($notifiable, $notification);

        if (blank($number)) {
            Log::warning('Encountered blank mobile phone number when sending notification.', [
                'notifiable' => $notifiable,
                'notification' => $notification,
            ]);

            return;
        }

        $this->sendSms->send([
            'sms_text' => $message->message,
            'mobile_number' => $number,
            'sender_id' => $message->from,
        ]);
    }

    private function resolveMobileNumber(object $notifiable, Notification $notification): string
    {
        throw_unless(
            method_exists($notifiable, 'routeNotificationFor'),
            new RuntimeException('The subject of an SMS must be notifiable.'),
        );

        $number = $notifiable->routeNotificationFor('sms', $notification) ?? null;

        return is_string($number)
            ? $number
            : '';
    }

    private function resolveMessage(object $notifiable, Notification $notification): SmsMessage
    {
        throw_unless(
            method_exists($notification, 'toSms'),
            new RuntimeException('An SMS notification must have a `toSms` method.'),
        );

        $message = $notification->toSms($notifiable) ?? null;

        throw_unless(
            $message instanceof SmsMessage,
            new RuntimeException(sprintf("An SMS notification's `toSms` method must return `%s`.", SmsMessage::class)),
        );

        return $message;
    }
}
