<?php

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self buildingUnitPlan()
 * @method static self buildingUnitPlanOfAmalgamation()
 * @method static self buildingUnitPlanOfResubdivision()
 * @method static self clusterPlan()
 * @method static self communityPlan()
 * @method static self crownPlan()
 * @method static self depositedPlan()
 * @method static self diagram()
 * @method static self filedPlan()
 * @method static self GROPlan()
 * @method static self groupTitlePlan()
 * @method static self groupTitlePlanOfAmalgamation()
 * @method static self groupTitlePlanOfResubdivision()
 * @method static self groupTitlesPlan()
 * @method static self groupTitlesPlanOfAmalgamation()
 * @method static self groupTitlesPlanOfResubdivision()
 * @method static self hundredPlan()
 * @method static self leaseholdBuildingUnitPlan(SouthBank)()
 * @method static self lodgedPlan()
 * @method static self lowerBuildingUnitPlan()
 * @method static self mixedCommunityPlan()
 * @method static self mixedPrecinctPlan()
 * @method static self mixedStratumPlan()
 * @method static self outOfHundredPlan()
 * @method static self plan()
 * @method static self planOfConsolidation()
 * @method static self planOfSubdivision()
 * @method static self registeredPlan()
 * @method static self roadPlan()
 * @method static self strataPlan()
 * @method static self stratumPlan(SouthBank)()
 * @method static self stratumPlanOfAmalgamation(SouthBank)()
 * @method static self stratumPlanOfSubdivision(SouthBank)()
 * @method static self surveyPlan()
 * @method static self surveyStrataPlan()
 * @method static self townPlan()
 * @method static self upperBuildingUnitPlan()
 *
 * @method static bool isBuildingUnitPlan(int|string $value = null)
 * @method static bool isBuildingUnitPlanOfAmalgamation(int|string $value = null)
 * @method static bool isBuildingUnitPlanOfResubdivision(int|string $value = null)
 * @method static bool isClusterPlan(int|string $value = null)
 * @method static bool isCommunityPlan(int|string $value = null)
 * @method static bool isCrownPlan(int|string $value = null)
 * @method static bool isDepositedPlan(int|string $value = null)
 * @method static bool isDiagram(int|string $value = null)
 * @method static bool isFiledPlan(int|string $value = null)
 * @method static bool isGROPlan(int|string $value = null)
 * @method static bool isGroupTitlePlan(int|string $value = null)
 * @method static bool isGroupTitlePlanOfAmalgamation(int|string $value = null)
 * @method static bool isGroupTitlePlanOfResubdivision(int|string $value = null)
 * @method static bool isGroupTitlesPlan(int|string $value = null)
 * @method static bool isGroupTitlesPlanOfAmalgamation(int|string $value = null)
 * @method static bool isGroupTitlesPlanOfResubdivision(int|string $value = null)
 * @method static bool isHundredPlan(int|string $value = null)
 * @method static bool isLeaseholdBuildingUnitPlan(SouthBank)(int|string $value = null)
 * @method static bool isLodgedPlan(int|string $value = null)
 * @method static bool isLowerBuildingUnitPlan(int|string $value = null)
 * @method static bool isMixedCommunityPlan(int|string $value = null)
 * @method static bool isMixedPrecinctPlan(int|string $value = null)
 * @method static bool isMixedStratumPlan(int|string $value = null)
 * @method static bool isOutOfHundredPlan(int|string $value = null)
 * @method static bool isPlan(int|string $value = null)
 * @method static bool isPlanOfConsolidation(int|string $value = null)
 * @method static bool isPlanOfSubdivision(int|string $value = null)
 * @method static bool isRegisteredPlan(int|string $value = null)
 * @method static bool isRoadPlan(int|string $value = null)
 * @method static bool isStrataPlan(int|string $value = null)
 * @method static bool isStratumPlan(SouthBank)(int|string $value = null)
 * @method static bool isStratumPlanOfAmalgamation(SouthBank)(int|string $value = null)
 * @method static bool isStratumPlanOfSubdivision(SouthBank)(int|string $value = null)
 * @method static bool isSurveyPlan(int|string $value = null)
 * @method static bool isSurveyStrataPlan(int|string $value = null)
 * @method static bool isTownPlan(int|string $value = null)
 * @method static bool isUpperBuildingUnitPlan(int|string $value = null)
 */
class PlanType extends Enum
{
    protected static function values(): array
    {
        return [
            'buildingUnitPlan' => 'Building Unit Plan',
            'buildingUnitPlanOfAmalgamation' => 'Building Unit Plan of Amalgamation',
            'buildingUnitPlanOfResubdivision' => 'Building Unit Plan of Resubdivision',
            'clusterPlan' => 'Cluster Plan',
            'communityPlan' => 'Community Plan',
            'crownPlan' => 'Crown Plan',
            'depositedPlan' => 'Deposited Plan',
            'diagram' => 'Diagram',
            'filedPlan' => 'Filed Plan',
            'GROPlan' => 'GRO Plan',
            'groupTitlePlan' => 'Group Title Plan',
            'groupTitlePlanOfAmalgamation' => 'Group Title Plan of Amalgamation',
            'groupTitlePlanOfResubdivision' => 'Group Title Plan of Resubdivision',
            'groupTitlesPlan' => 'Group Titles Plan',
            'groupTitlesPlanOfAmalgamation' => 'Group Titles Plan of Amalgamation',
            'groupTitlesPlanOfResubdivision' => 'Group Titles Plan of Resubdivision',
            'hundredPlan' => 'Hundred Plan',
            'leaseholdBuildingUnitPlan(SouthBank)' => 'Leasehold Building Unit Plan (South Bank)',
            'lodgedPlan' => 'Lodged Plan',
            'lowerBuildingUnitPlan' => 'Lower Building Unit Plan',
            'mixedCommunityPlan' => 'Mixed Community Plan',
            'mixedPrecinctPlan' => 'Mixed Precinct Plan',
            'mixedStratumPlan' => 'Mixed Stratum Plan',
            'outOfHundredPlan' => 'Out of Hundred Plan',
            'plan' => 'Plan',
            'planOfConsolidation' => 'Plan of Consolidation',
            'planOfSubdivision' => 'Plan of Subdivision',
            'registeredPlan' => 'Registered Plan',
            'roadPlan' => 'Road Plan',
            'strataPlan' => 'Strata Plan',
            'stratumPlan(SouthBank)' => 'Stratum Plan (South Bank)',
            'stratumPlanOfAmalgamation(SouthBank)' => 'Stratum Plan of Amalgamation (South Bank)',
            'stratumPlanOfSubdivision(SouthBank)' => 'Stratum Plan of Subdivision (South Bank)',
            'surveyPlan' => 'Survey Plan',
            'surveyStrataPlan' => 'Survey Strata Plan',
            'townPlan' => 'Town Plan',
            'upperBuildingUnitPlan' => 'Upper Building Unit Plan',
        ];
    }
}
