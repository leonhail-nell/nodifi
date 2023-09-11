<?php

namespace App\Nodifi\Enum\Values;

use App\TypeScriptTransformer\AsConstEnumTransformer;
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
 * @method static bool isConsumerIndividual(int|string $value = null)
 * @method static bool isConsumerIndividualNonBorrowingSpouse(int|string $value = null)
 * @method static bool isConsumerJoint(int|string $value = null)
 * @method static bool isCommercialCompany(int|string $value = null)
 * @method static bool isCommercialPartnership(int|string $value = null)
 * @method static bool isCommercialPAYGChattelMortgage(int|string $value = null)
 * @method static bool isCommercialSoleTrader(int|string $value = null)
 * @method static bool isCommercialTrustIndividualTrustee(int|string $value = null)
 * @method static bool isCommercialTrustCompanyTrustee(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class ApplicationType extends Value
{
    public function toNectar(): ?string
    {
        return [
            'Consumer - Individual' => 'Individual',
            'Consumer - Individual - Non Borrowing Spouse' => 'Individual w NBS',
            'Consumer - Joint' => 'Joint',
            'Commercial - Company' => 'Company',
            'Commercial - Partnership' => 'Partnership',
            'Commercial - PAYG Chattel Mortgage' => 'PAYG Chattel Mortgage',
            'Commercial - Sole Trader' => 'Sole Trader',
            'Commercial - Trust - Individual Trustee' => 'Trust - Individual as Trustee',
            'Commercial - Trust - Company Trustee' => 'Trust - Company as Trustee',
        ][$this->label] ?? $this->value;
    }
}
