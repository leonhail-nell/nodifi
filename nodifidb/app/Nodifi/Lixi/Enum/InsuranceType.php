<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self bodyCorporate()
 * @method static self buildingInsurance()
 * @method static self buildingReplacement()
 * @method static self comprehensive()
 * @method static self consumerCreditInsurance()
 * @method static self disablement()
 * @method static self fire()
 * @method static self homeContentsInsurance()
 * @method static self incomeProtection()
 * @method static self involuntaryUnemployment()
 * @method static self landOnly()
 * @method static self lifeInsurance()
 * @method static self lmi()
 * @method static self other()
 * @method static self professionalIndemnity()
 * @method static self publicLiability()
 * @method static self theft()
 * @method static self thirdParty()
 * @method static self thirdPartyFireandTheft()
 * @method static self titleInsurance()
 * @method static self trauma()
 * @method static self isBodyCorporate(int|string $value = null)
 * @method static self isBuildingInsurance(int|string $value = null)
 * @method static self isBuildingReplacement(int|string $value = null)
 * @method static self isComprehensive(int|string $value = null)
 * @method static self isConsumerCreditInsurance(int|string $value = null)
 * @method static self isDisablement(int|string $value = null)
 * @method static self isFire(int|string $value = null)
 * @method static self isHomeContentsInsurance(int|string $value = null)
 * @method static self isIncomeProtection(int|string $value = null)
 * @method static self isInvoluntaryUnemployment(int|string $value = null)
 * @method static self isLandOnly(int|string $value = null)
 * @method static self isLifeInsurance(int|string $value = null)
 * @method static self isLMI(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isProfessionalIndemnity(int|string $value = null)
 * @method static self isPublicLiability(int|string $value = null)
 * @method static self isTheft(int|string $value = null)
 * @method static self isThirdParty(int|string $value = null)
 * @method static self isThirdPartyFireandTheft(int|string $value = null)
 * @method static self isTitleInsurance(int|string $value = null)
 * @method static self isTrauma(int|string $value = null)
 */
class InsuranceType extends Enum
{
    protected static function values(): array
    {
        return [
            'bodyCorporate' => 'Body Corporate',
            'buildingInsurance' => 'Building Insurance',
            'buildingReplacement' => 'Building Replacement',
            'comprehensive' => 'Comprehensive',
            'consumerCreditInsurance' => 'Consumer Credit Insurance',
            'disablement' => 'Disablement',
            'fire' => 'Fire',
            'homeContentsInsurance' => 'Home Contents Insurance',
            'incomeProtection' => 'Income Protection',
            'involuntaryUnemployment' => 'Involuntary Unemployment',
            'landOnly' => 'Land Only',
            'lifeInsurance' => 'Life Insurance',
            'lmi' => 'LMI',
            'other' => 'Other',
            'professionalIndemnity' => 'Professional Indemnity',
            'publicLiability' => 'Public Liability',
            'theft' => 'Theft',
            'thirdParty' => 'Third Party',
            'thirdPartyFireandTheft' => 'Third Party Fire and Theft',
            'titleInsurance' => 'Title Insurance',
            'trauma' => 'Trauma',
        ];
    }
}
