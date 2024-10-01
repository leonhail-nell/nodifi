<?php

declare(strict_types=1);

namespace App\SMS\Data\SaloonResponses;

use App\Data\Data;
use App\SMS\Enums\SmsStatus;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;

class SmsMagicStatusData extends Data
{
    private const STATUS_DELIVERED = 'Delivered';

    private const STATUS_INVALID_MOBILE = 'failed : INVALID-MOBILE-NUMBER';

    private const STATUS_INVALID_ID = 'INVALID-SMS-ID';

    private const STATUS_UNDELIVERED = 'Undelivered';

    private const STATUS_EXPIRED = 'Message not sent as account expired';

    private const DELIVERED_EMPTY = 'None';

    public function __construct(
        public ?string $id,
        public ?string $status,
        public ?string $deliveredOn,
    ) {}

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
        if ($this->status === self::STATUS_DELIVERED) {
            return SmsStatus::Delivered;
        }

        if ($this->status === self::STATUS_UNDELIVERED) {
            return SmsStatus::Sent;
        }

        if ($this->failed()) {
            return SmsStatus::FailedToSend;
        }

        if ($this->status === self::STATUS_INVALID_MOBILE) {
            return SmsStatus::WrongNumber;
        }

        return SmsStatus::Sending;
    }

    public function success(): bool
    {
        return ! $this->failed();
    }

    private function failed(): bool
    {
        // Note the status of the SMSMagic API is not consistent with the documentation.
        // The API will return "Success" when the SMS has failed to send due to various
        // reasons.
        $errorCollection = collect([
            $this::STATUS_INVALID_ID,
            $this::STATUS_UNDELIVERED,
        ]);

        return ($this->deliveredOn === self::DELIVERED_EMPTY && $this->status === self::STATUS_EXPIRED) ||
            (is_null($this->deliveredOn) && $errorCollection->contains($this->status));
    }
}
