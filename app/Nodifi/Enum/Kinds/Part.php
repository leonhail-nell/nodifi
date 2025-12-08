<?php

namespace App\Nodifi\Enum\Kinds;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self part()
 * @method static self applicant()
 * @method static self beneficialOwner()
 * @method static self director()
 * @method static self guarantor()
 * @method static self nonBorrowingSpouse()
 * @method static self partner()
 * @method static self purchaserSourcing()
 * @method static self referenceAccountant()
 * @method static self referenceBusiness()
 * @method static self referenceLandlord()
 * @method static self referencePersonal()
 * @method static self trustee()
 * @method static self keyContact()
 * @method static self specialPurposeVehicle()
 * @method static self solicitor()
 * @method static self accountant()
 * @method static bool isPart(int|string $value = null)
 * @method static bool isApplicant(int|string $value = null)
 * @method static bool isBeneficialOwner(int|string $value = null)
 * @method static bool isDirector(int|string $value = null)
 * @method static bool isGuarantor(int|string $value = null)
 * @method static bool isNonBorrowingSpouse(int|string $value = null)
 * @method static bool isPartner(int|string $value = null)
 * @method static bool isPurchaserSourcing(int|string $value = null)
 * @method static bool isReferenceAccountant(int|string $value = null)
 * @method static bool isReferenceBusiness(int|string $value = null)
 * @method static bool isReferenceLandlord(int|string $value = null)
 * @method static bool isReferencePersonal(int|string $value = null)
 * @method static bool isTrustee(int|string $value = null)
 * @method static bool isKeyContact(int|string $value = null)
 * @method static bool isSpecialPurposeVehicle(int|string $value = null)
 * @method static bool isSolicitor(int|string $value = null)
 * @method static bool isAccountant(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Part extends Kind
{
    protected static function values(): array
    {
        return [
            'part' => '3-1',
            'applicant' => '3-2',
            'beneficialOwner' => '3-3',
            'director' => '3-4',
            'guarantor' => '3-5',
            'nonBorrowingSpouse' => '3-6',
            'partner' => '3-7',
            'purchaserSourcing' => '3-8',
            'referenceAccountant' => '3-9',
            'referenceBusiness' => '3-10',
            'referenceLandlord' => '3-11',
            'referencePersonal' => '3-12',
            'trustee' => '3-13',
            'keyContact' => '3-14',
            'specialPurposeVehicle' => '3-15',
            'solicitor' => '3-16',
            'accountant' => '3-17',
        ];
    }

    public function toNodifiCrmRole(): ?string
    {
        return match (true) {
            self::isApplicant() => 'Applicant',
            self::isBeneficialOwner() => 'Beneficial Owner',
            self::isDirector() => 'Director',
            self::isGuarantor() => 'Guarantor',
            self::isPartner() => 'Partner',
            self::isTrustee() => 'Trustee',
            default => null,
        };
    }
}
