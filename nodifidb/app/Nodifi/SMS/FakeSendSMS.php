<?php

namespace App\Nodifi\SMS;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use PHPUnit\Framework\Assert as PHPUnit;

class FakeSendSMS
{
    protected array $sms = [];

    public function send(array $params, bool $success = true): array
    {
        $params['mobile_number'] = preg_replace('/[^\d]+/', '', $params['mobile_number']);

        $this->sms[] = $params;

        return [
            'status' => $success ? 200 : 400,
            'data' => array_filter([
                'message' => $success
                    ? 'Text message has been successfully sent.'
                    : 'Error. Unable to send message.',
                'sms-queue-id' => $success ? Str::random(8) : null,
                'mobile-number' => $params['mobile_number'],
            ]),
        ];
    }

    /**
     * @param  callable|array  $sendable
     * @param  int|null  $times
     */
    public function assertSent($sendable, $times = null): void
    {
        if (is_numeric($times)) {
            $this->assertSentTimes($sendable, $times);

            return;
        }

        PHPUnit::assertTrue(
            $this->sent($sendable)->isNotEmpty(),
             'The expected SMS was not sent'
        );
    }

    /**
     * @param  callable|array  $sendable
     * @param  int  $times
     */
    public function assertSentTimes($sendable, $times = 1): void
    {
        PHPUnit::assertTrue(
            ($count = $this->sent($sendable)->count()) === $times,
            "The expected SMS was sent {$count} times instead of {$times} times."
        );
    }

    /**
     * @param  callable|array  $sendable
     */
    public function assertNotSent($sendable): void
    {
        PHPUnit::assertTrue(
            $this->sent($sendable)->isEmpty(),
            'The unexpected SMS was sent.'
        );
    }

    public function assertNothingSent(): void
    {
        $count = count($this->sms);

        PHPUnit::assertEmpty($this->sms, "{$count} SMS were sent unexpectedly.");
    }

    /**
     * @param  callable|array  $sendable
     */
    public function sent($sendable, $callback = null): Collection
    {
        if (! $this->hasSent($sendable)) {
            return collect();
        }

        $callback = $callback ?: fn () => true;

        return $this->smsOf($sendable)->filter(fn ($sendable) => $callback($sendable));
    }

    /**
     * @param  callable|array  $sendable
     */
    public function hasSent($sendable): bool
    {
        return $this->smsOf($sendable)->isNotEmpty();
    }

    /**
     * @param  callable|array  $sendable
     */
    protected function smsOf($sendable): Collection
    {
        if (is_array($sendable)) {
            return collect($this->sms)->filter(fn ($sms) => empty(array_diff_assoc($sendable, $sms)));
        }

        return collect($this->sms)->filter(fn ($sms) => $sendable($sms));
    }
}
