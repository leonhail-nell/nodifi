<?php

declare(strict_types=1);

namespace App\Calculators\StructuredPayments\Data;

use App\Data\Data;
use App\Nodifi\Money\Money;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\Date;
use Spatie\LaravelData\Attributes\WithTransformer;
use Spatie\LaravelData\Transformers\DateTimeInterfaceTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class AdditionalPayment extends Data
{
    public function __construct(
        public int $period,
        #[WithTransformer(DateTimeInterfaceTransformer::class, format: 'd/m/Y')]
        public CarbonInterface $date,
        public Money $amount,
        public bool $plusRegularPayment = false,
    ) {}

    public static function none(int $period, CarbonInterface $date): static
    {
        return new self(
            period: $period,
            date: $date,
            amount: Money::make(0),
        );
    }

    public static function fromArray(array $data): static
    {
        return new self(
            period: $data['period'],
            date: rescue(
                callback: fn () => Date::createFromFormat('d/m/Y', $data['date']),
                rescue: fn () => Date::parse($data['date']),
                report: false
            ),
            amount: Money::make($data['paymentAmount'] ?? 0),
            plusRegularPayment: $data['plusRegularPayment'] ?? false,
        );
    }
}
