<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Enums;

use Spatie\Enum\Enum;

/**
 * @method static self trustFlag()
 * @method static self statusFlag()
 * @method static self countryFlag()
 * @method static self panamaFlag()
 * @method static self jointOwnershipFlag()
 * @method static self nonBeneficiallyHeldSharesFlag()
 * @method static self dataShareFlag()
 * @method static self pulledFailFlag()
 * @method static self unlistedPublicCompanyFlag()
 * @method static self listedPublicCompanyFlag()
 * @method static self genericPublicCompanyFlag()
 * @method static self GSTFlag()
 * @method static self dataIssueFlag()
 * @method static self possiblePublicCompanyFlag()
 * @method static self smfNotComplying()
 * @method static self verificationFailed()
 * @method static self nodeUnlocked()
 * @method static self pepAndSanctionsFlag()
 * @method static self pepFlag()
 * @method static self sanctionsFlag()
 * @method static self trMissingSignature()
 * @method static self trMissingCertification()
 * @method static self recursiveFlag()
 * @method static self noCharity()
 * @method static self IndustriesFlag()
 * @method static self unidentifiedFlag()
 * @method static self noSignificantShareholders()
 * @method static self undertakingsRegister()
 * @method static self disqualificationRegister()
 * @method static self disqualificationRevokedRegister()
 * @method static self unaccountedSharesFlag()
 * @method static self foreignEntityBOFlag()
 * @method static self foreignIndividualBOFlag()
 */
class FlagDescriptor extends Enum
{
}
