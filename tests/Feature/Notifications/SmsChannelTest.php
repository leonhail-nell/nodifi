<?php

declare(strict_types=1);

namespace Tests\Feature\Notifications;

use App\Models\Application\Person;
use App\Notifications\Data\SmsMessage;
use App\Notifications\SmsChannel;
use App\SMS\SMS;
use Illuminate\Notifications\Notification;
use RuntimeException;
use Tests\TenantedTestCase;

uses(TenantedTestCase::class);

class TestNotification extends Notification
{
    public function via()
    {
        return [
            SmsChannel::class,
        ];
    }

    public function toSms(): SmsMessage
    {
        return new SmsMessage('from', 'test');
    }
}

class TestNotificationWithoutSms extends Notification
{
    public function via()
    {
        return [
            SmsChannel::class,
        ];
    }
}

class TestNotificationWithIncorrectSms extends Notification
{
    public function via()
    {
        return [
            SmsChannel::class,
        ];
    }

    public function toSms(): string
    {
        return 'not a dto';
    }
}

class TestSms implements SMS
{
    public array $recieved = [];

    public function send(string $to, string $message, string $sender = 'Nodifi'): bool
    {
        $this->recieved[] = [
            'to' => $to,
            'message' => $message,
            'sender' => $sender,
        ];

        return true;
    }
}

it('sends an sms for a notifiable', function () {
    $testSms = new TestSms();

    app()->bind(SMS::class, fn () => $testSms);

    $notifiable = Person::factory()->create([
        'mobile_phone' => '0400000000',
    ]);

    $notifiable->notify(new TestNotification());

    expect(count($testSms->recieved))->toBeOne();

    expect($testSms->recieved[0])
        ->to->toBe('0400000000')
        ->sender->toBe('from')
        ->message->toBe('test');
});

it('does not send an sms for an empty number', function () {
    $testSms = new TestSms();

    app()->bind(SMS::class, fn () => $testSms);

    $notifiable = Person::factory()->create([
        'mobile_phone' => '',
    ]);

    $notifiable->notify(new TestNotification());

    expect(count($testSms->recieved))->toBe(0);
});

it('fails for notifiables that cannot resolve a message', function () {
    $testSms = new TestSms();

    app()->bind(SMS::class, fn () => $testSms);

    $notifiable = Person::factory()->create([
        'mobile_phone' => '0400000000',
    ]);

    $notifiable->notify(new TestNotificationWithoutSms());
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: 'An SMS notification must have a `toSms` method.',
);

it('fails for notifications that incorrectly resolve a message', function () {
    $testSms = new TestSms();

    app()->bind(SMS::class, fn () => $testSms);

    $notifiable = Person::factory()->create([
        'mobile_phone' => '0400000000',
    ]);

    $notifiable->notify(new TestNotificationWithIncorrectSms());
})->throws(
    exception: RuntimeException::class,
    exceptionMessage: sprintf("An SMS notification's `toSms` method must return `%s`.", SmsMessage::class),
);
