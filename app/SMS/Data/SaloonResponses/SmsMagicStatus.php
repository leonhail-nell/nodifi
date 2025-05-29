<?php

declare(strict_types=1);

namespace App\SMS\Data\SaloonResponses;

use App\SMS\Enums\SmsStatus;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

final readonly class SmsMagicStatus
{
    private const STATUS_DELIVERED = 'Delivered';

    private const STATUS_INVALID_MOBILE = 'failed : INVALID-MOBILE-NUMBER';

    private const STATUS_INVALID_ID = 'INVALID-SMS-ID';

    private const STATUS_UNDELIVERED = 'Undelivered';

    private const STATUS_EXPIRED = 'Message not sent as account expired';

    private const STATUS_CREDITS = 'Message not sent as credits expired';

    private const DELIVERED_EMPTY = 'None';

    public function __construct(
        public ?string $id,
        public ?string $status,
        public ?string $deliveredOn,
    ) {}

    public static function fromSmsMagicQueue(SmsMagicSend $smsMagicSendData): self
    {
        return new self(
            id: $smsMagicSendData->id,
            status: $smsMagicSendData->status,
            deliveredOn: null,
        );
    }

    public static function fromSmsMagicStatus(array $smsMagicStatus): self
    {
        return new self(
            id: $smsMagicStatus['sms_id'],
            status: $smsMagicStatus['status'],
            deliveredOn: $smsMagicStatus['delivered_on'],
        );
    }

    public static function undelivered(string $smsId): self
    {
        return new self(
            id: $smsId,
            status: self::STATUS_UNDELIVERED,
            deliveredOn: null,
        );
    }

    public static function invalidMobile(): self
    {
        return new self(
            id: self::STATUS_INVALID_ID,
            status: self::STATUS_INVALID_MOBILE,
            deliveredOn: null,
        );
    }

    public function deliveredDateTime(): ?CarbonInterface
    {
        if (is_null($this->deliveredOn) || $this->deliveredOn === self::DELIVERED_EMPTY) {
            return null;
        }

        return Date::parse($this->deliveredOn);
    }

    public function smsStatus(): SmsStatus
    {
        return match ($this->status) {
            self::STATUS_DELIVERED => SmsStatus::Delivered,
            self::STATUS_UNDELIVERED => SmsStatus::Sent,
            self::STATUS_INVALID_MOBILE => SmsStatus::WrongNumber,
            self::STATUS_EXPIRED,
            self::STATUS_INVALID_ID => SmsStatus::FailedToSend,
            self::STATUS_CREDITS => SmsStatus::NoCredits,
            default => SmsStatus::Sending,
        };
    }

    public function success(): bool
    {
        return match ($this->status) {
            self::STATUS_DELIVERED,
            self::STATUS_UNDELIVERED => true,
            default => false,
        };
    }
}
