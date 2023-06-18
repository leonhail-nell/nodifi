<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\FinanceOne\Enum;

use App\Nodifi\Enum\Concerns\MapsToLender;
use App\Nodifi\Enum\Contracts\Nodifiable;
use App\Nodifi\Enum\Values\Visa;
use Spatie\Enum\Enum;

/**
 * @method static self notListed()
 * @method static self permanentPartnerVisaMigrant100()
 * @method static self skilledIndependentVisa175()
 * @method static self skilledSponsoredVisa176()
 * @method static self employeeNominatedScheme186()
 * @method static self regionalSponsoredMigrationScheme187()
 * @method static self skilledIndependentVisa189()
 * @method static self skilledNominatedVisa190()
 * @method static self refugeeVisa200()
 * @method static self globalSpecialHumanitarian202()
 * @method static self skilledWorkersVisa457()
 * @method static self skilledRegionalSponsoredVisa475()
 * @method static self skilledRegionalVisa489()
 * @method static self safeHavenEnterpriseVisa790()
 * @method static self permanentPartnerVisaResident801()
 * @method static self protectionVisa866()
 * @method static self skilledRegionalVisa887()
 * @method static bool isNotListed(int|string $value = null)
 * @method static bool isPermanentPartnerVisaMigrant100(int|string $value = null)
 * @method static bool isSkilledNndependentVisa175(int|string $value = null)
 * @method static bool isSkilledSponsoredVisa176(int|string $value = null)
 * @method static bool isEmployeeNominatedScheme186(int|string $value = null)
 * @method static bool isRegionalSponsoredMigrationScheme187(int|string $value = null)
 * @method static bool isSkilledIndependentVisa189(int|string $value = null)
 * @method static bool isSkilledNominatedVisa190(int|string $value = null)
 * @method static bool isRefugeeVisa200(int|string $value = null)
 * @method static bool isGlobalSpecialHumanitarian202(int|string $value = null)
 * @method static bool isSkilledWorkersVisa457(int|string $value = null)
 * @method static bool isSkilledRegionalSponsoredVisa475(int|string $value = null)
 * @method static bool isSkilledRegionalVisa489(int|string $value = null)
 * @method static bool isSafeHavenEnterpriseVisa790(int|string $value = null)
 * @method static bool isPermanentPartnerVisaResident801(int|string $value = null)
 * @method static bool isProtectionVisa866(int|string $value = null)
 * @method static bool isSkilledRegionalVisa887(int|string $value = null)
 */
class VisaType extends Enum implements Nodifiable
{
    use MapsToLender;

    public static function map(): array
    {
        return [
            Visa::visa100()->value => static::permanentPartnerVisaMigrant100()->value,
            Visa::visa175()->value => static::skilledIndependentVisa175()->value,
            Visa::visa176()->value => static::skilledSponsoredVisa176()->value,
            Visa::visa186()->value => static::employeeNominatedScheme186()->value,
            Visa::visa187()->value => static::regionalSponsoredMigrationScheme187()->value,
            Visa::visa189()->value => static::skilledIndependentVisa189()->value,
            Visa::visa190()->value => static::skilledNominatedVisa190()->value,
            Visa::visa200()->value => static::refugeeVisa200()->value,
            Visa::visa202()->value => static::globalSpecialHumanitarian202()->value,
            Visa::visa457()->value => static::skilledWorkersVisa457()->value,
            Visa::visa489()->value => static::skilledRegionalVisa489()->value,
            Visa::visa790()->value => static::safeHavenEnterpriseVisa790()->value,
            Visa::visa801()->value => static::permanentPartnerVisaResident801()->value,
            Visa::visa866()->value => static::protectionVisa866()->value,
            Visa::visa887()->value => static::skilledRegionalVisa887()->value,
        ];
    }

    public function nodifiEnum(): string
    {
        return Visa::class;
    }

    protected static function values(): array
    {
        return [
            'notListed' => 'not_listed',
            'permanentPartnerVisaMigrant100' => 'permanent_partner_visa_migrant_100',
            'skilledIndependentVisa175' => 'skilled_independent_visa_175',
            'skilledSponsoredVisa176' => 'skilled_sponsored_visa_176',
            'employeeNominatedScheme186' => 'employee_nominated_scheme_186',
            'regionalSponsoredMigrationScheme187' => 'regional_sponsored_migration_scheme_187',
            'skilledIndependentVisa189' => 'skilled_independent_visa_189',
            'skilledNominatedVisa190' => 'skilled_nominated_visa_190',
            'refugeeVisa200' => 'refugee_visa_200',
            'globalSpecialHumanitarian202' => 'global_special_humanitarian_202',
            'skilledWorkersVisa457' => 'skilled_workers_visa_457',
            'skilledRegionalSponsoredVisa475' => 'skilled_regional_sponsored_visa_475',
            'skilledRegionalVisa489' => 'skilled_regional_visa_489',
            'safeHavenEnterpriseVisa790' => 'safe_haven_enterprise_visa_790',
            'permanentPartnerVisaResident801' => 'permanent_partner_visa_resident_801',
            'protectionVisa866' => 'protection_visa_866',
            'skilledRegionalVisa887' => 'skilled_regional_visa_887',
        ];
    }
}
