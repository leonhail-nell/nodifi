<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self countryOfTaxAssociationDoesNotIssueATIN()
 * @method static self countryOfTaxAssociationDoesNotRequireTINToBeDisclosed()
 * @method static self entityHasAppliedForATIN()
 * @method static self entityIsOtherwiseUnableToObtainATINOrEquivalentNumber()
 * @method static bool isCountryOfTaxAssociationDoesNotIssueATIN(int|string $value = null)
 * @method static bool isCountryOfTaxAssociationDoesNotRequireTINToBeDisclosed(int|string $value = null)
 * @method static bool isEntityHasAppliedForATIN(int|string $value = null)
 * @method static bool isEntityIsOtherwiseUnableToObtainATINOrEquivalentNumber(int|string $value = null)
 */
class TinNotProvidedReason extends Enum
{
    protected static function values(): array
    {
        return [
            'countryOfTaxAssociationDoesNotIssueATIN' => 'Country of Tax Association Does Not Issue a TIN',
            'countryOfTaxAssociationDoesNotRequireTINToBeDisclosed' => 'Country of Tax Association Does Not Require TIN to Be Disclosed',
            'entityHasAppliedForATIN' => 'Entity Has Applied for a TIN',
            'entityIsOtherwiseUnableToObtainATINOrEquivalentNumber' => 'Entity Is Otherwise Unable to Obtain a TIN or Equivalent Number',
        ];
    }
}
