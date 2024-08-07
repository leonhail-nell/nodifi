<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self 4WallsLtd()
 * @method static self acceleratedWealthSystems(Quantum)()
 * @method static self affordableHousingConsultingPtyLtd()
 * @method static self affordableManagementCorporationPtyLtd()
 * @method static self aspireHousingGroup()
 * @method static self brisbaneHousingCompanyLtd()
 * @method static self communityHousingCanberraLtd()
 * @method static self ethanAffordableHousing()
 * @method static self providenceHousingPtyLtd()
 * @method static self quantumHousingGroup()
 * @method static self queenslandAffordableHousingConsortium()
 * @method static self questusFundsManagementPtyLtd()
 * @method static self urbanAffordableHousingCorporation()
 * @method static self yaranResidentialInvestmentsPtyLtd()
 * @method static bool is4WallsLtd(int|string $value = null)
 * @method static bool isAcceleratedWealthSystems(Quantum)(int|string $value = null)
 * @method static bool isAffordableHousingConsultingPtyLtd(int|string $value = null)
 * @method static bool isAffordableManagementCorporationPtyLtd(int|string $value = null)
 * @method static bool isAspireHousingGroup(int|string $value = null)
 * @method static bool isBrisbaneHousingCompanyLtd(int|string $value = null)
 * @method static bool isCommunityHousingCanberraLtd(int|string $value = null)
 * @method static bool isEthanAffordableHousing(int|string $value = null)
 * @method static bool isProvidenceHousingPtyLtd(int|string $value = null)
 * @method static bool isQuantumHousingGroup(int|string $value = null)
 * @method static bool isQueenslandAffordableHousingConsortium(int|string $value = null)
 * @method static bool isQuestusFundsManagementPtyLtd(int|string $value = null)
 * @method static bool isUrbanAffordableHousingCorporation(int|string $value = null)
 * @method static bool isYaranResidentialInvestmentsPtyLtd(int|string $value = null)
 */
class NrasConsortium extends Enum
{
    protected static function values(): array
    {
        return [
            '4WallsLtd' => '4 Walls Ltd',
            'acceleratedWealthSystems(Quantum)' => 'Accelerated Wealth Systems (Quantum)',
            'affordableHousingConsultingPtyLtd' => 'Affordable Housing Consulting Pty Ltd',
            'affordableManagementCorporationPtyLtd' => 'Affordable Management Corporation Pty Ltd',
            'aspireHousingGroup' => 'Aspire Housing Group',
            'brisbaneHousingCompanyLtd' => 'Brisbane Housing Company Ltd',
            'communityHousingCanberraLtd' => 'Community Housing Canberra Ltd',
            'ethanAffordableHousing' => 'Ethan Affordable Housing',
            'providenceHousingPtyLtd' => 'Providence Housing Pty Ltd',
            'quantumHousingGroup' => 'Quantum Housing Group',
            'queenslandAffordableHousingConsortium' => 'Queensland Affordable Housing Consortium',
            'questusFundsManagementPtyLtd' => 'Questus Funds Management Pty Ltd',
            'urbanAffordableHousingCorporation' => 'Urban Affordable Housing Corporation',
            'yaranResidentialInvestmentsPtyLtd' => 'Yaran Residential Investments Pty Ltd',
        ];
    }
}
