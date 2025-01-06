<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\Concerns\TriesFromNull;
use App\Nodifi\Enum\Kinds\Loan;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self consumerIndividual()
 * @method static self consumerIndividualNonBorrowingSpouse()
 * @method static self consumerJoint()
 * @method static self commercialCompany()
 * @method static self commercialPartnership()
 * @method static self commercialPAYGChattelMortgage()
 * @method static self commercialSoleTrader()
 * @method static self commercialTrustIndividualTrustee()
 * @method static self commercialTrustCompanyTrustee()
 * @method static self commercialLending()
 * @method static bool isConsumerIndividual(int|string $value = null)
 * @method static bool isConsumerIndividualNonBorrowingSpouse(int|string $value = null)
 * @method static bool isConsumerJoint(int|string $value = null)
 * @method static bool isCommercialCompany(int|string $value = null)
 * @method static bool isCommercialPartnership(int|string $value = null)
 * @method static bool isCommercialPAYGChattelMortgage(int|string $value = null)
 * @method static bool isCommercialSoleTrader(int|string $value = null)
 * @method static bool isCommercialTrustIndividualTrustee(int|string $value = null)
 * @method static bool isCommercialTrustCompanyTrustee(int|string $value = null)
 * @method static bool isCommercialLending(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class ApplicationType extends Value
{
    use TriesFromNull;

    public function isCommercial(): bool
    {
        return in_array($this, [
            static::commercialCompany(),
            static::commercialPartnership(),
            static::commercialPAYGChattelMortgage(),
            static::commercialSoleTrader(),
            static::commercialTrustIndividualTrustee(),
            static::commercialTrustCompanyTrustee(),
            static::commercialLending(),
        ]);
    }

    public function isConsumer(): bool
    {
        return in_array($this, [
            static::consumerIndividual(),
            static::consumerIndividualNonBorrowingSpouse(),
            static::consumerJoint(),
        ]);
    }

    public function isCommercialAsset(): bool
    {
        return in_array($this, [
            static::commercialCompany(),
            static::commercialPartnership(),
            static::commercialPAYGChattelMortgage(),
            static::commercialSoleTrader(),
            static::commercialTrustIndividualTrustee(),
            static::commercialTrustCompanyTrustee(),
        ]);
    }

    public function toLoanType(): Loan
    {
        return match ($this->value) {
            static::consumerIndividual()->value => Loan::individual(),
            static::consumerIndividualNonBorrowingSpouse()->value => Loan::individual(),
            static::consumerJoint()->value => Loan::individual(),
            static::commercialCompany()->value => Loan::company(),
            static::commercialPartnership()->value => Loan::partnership(),
            static::commercialPAYGChattelMortgage()->value => Loan::company(),
            static::commercialSoleTrader()->value => Loan::soleTrader(),
            static::commercialTrustIndividualTrustee()->value => Loan::trust(),
            static::commercialTrustCompanyTrustee()->value => Loan::trust(),
            static::commercialLending()->value => Loan::company(),
            default => throw new RuntimeException('An unhandled Application Type was encountered.')
        };
    }
}
