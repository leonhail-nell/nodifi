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

    public function assertSent(array $params): void
    {
        PHPUnit::assertTrue(
            $this->sent($params)->isNotEmpty(),
             'The expected SMS was not sent'
        );
    }

    public function assertSentTimes(array $params, $times = 1): void
    {
        PHPUnit::assertTrue(
            ($count = $this->sent($params)->count() === $times),
            "The expected SMS was sent {$count} times instead of {$times} times."
        );
    }

    public function assertNotSent(array $params): void
    {
        PHPUnit::assertTrue(
            $this->sent($params)->isEmpty(),
            'The unexpected SMS was sent.'
        );
    }

    public function assertNothingSent(): void
    {
        $count = count($this->sms);

        PHPUnit::assertEmpty($this->sms, "{$count} SMS were sent unexpectedly.");
    }

    public function sent(array $params, $callback = null): Collection
    {
        if (! $this->hasSent($params)) {
            return collect();
        }

        $callback = $callback ?: fn () => true;

        return $this->smsOf($params)->filter(fn ($params) => $callback($params));
    }

    public function hasSent(array $params): bool
    {
        return $this->smsOf($params)->isNotEmpty();
    }

    protected function smsOf(array $params): Collection
    {
        return collect($this->sms)->filter(fn ($sms) => empty(array_diff_assoc($params, $sms)));
    }
}
