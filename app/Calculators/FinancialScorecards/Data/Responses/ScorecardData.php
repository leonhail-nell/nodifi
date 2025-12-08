<?php

declare(strict_types=1);

namespace App\Calculators\FinancialScorecards\Data\Responses;

use App\ApplicationForms\Enquiry\Enums\CommercialEntityType;
use App\Data\Data;
use App\Models\Application\Business;
use App\Models\Application\Calculator;
use App\Models\Application\Person;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ScorecardData extends Data
{
    public function __construct(
        public string $scorecardId,
        public string $entityName,
        public CommercialEntityType $entityType,
    ) {}

    public static function fromCalculator(Calculator $calculator): self
    {
        return match (true) {
            $calculator->isForBusiness() => self::fromBusinessAndCalculator(
                $calculator,
                $calculator->businesses()->firstOrFail(),
            ),
            $calculator->isForPerson() => self::fromPersonAndCalculator(
                $calculator,
                $calculator->people()->firstOrFail(),
            ),
            default => throw new \RuntimeException('Calculator is not associated with a valid entity type.'),
        };
    }

    public static function fromBusinessAndCalculator(Calculator $calculator, Business $business): self
    {
        return new self(
            scorecardId: $calculator->id,
            entityName: $business->display_name,
            entityType: $business->kind
                ? CommercialEntityType::fromKind($business->kind)
                : CommercialEntityType::Company,
        );
    }

    public static function fromPersonAndCalculator(Calculator $calculator, Person $person): self
    {
        return new self(
            scorecardId: $calculator->id,
            entityName: $person->display_name,
            entityType: $person->is_sole_trader
                ? CommercialEntityType::SoleTrader
                : CommercialEntityType::Individual,
        );
    }
}
