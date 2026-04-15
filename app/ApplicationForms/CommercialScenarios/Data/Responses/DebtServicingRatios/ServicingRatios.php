<?php

declare(strict_types=1);

namespace App\ApplicationForms\CommercialScenarios\Data\Responses\DebtServicingRatios;

use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ExistingServicingRatios;
use App\ApplicationForms\CommercialScenarios\Data\DebtServicingRatios\ProposedServicingRatios;
use App\Data\Data;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ServicingRatios extends Data
{
    public function __construct(
        /** @var string[] $years */
        public array $years,
        #[DataCollectionOf(ServicingRatioData::class)]
        public DataCollection $data,
    ) {}

    /**
     * @param  Collection<array-key, ExistingServicingRatios>  $existingServicingRatios
     * @param  string[]  $years
     */
    public static function fromExistingServicingRatios(Collection $existingServicingRatios, array $years): self
    {
        return new static(
            years: $years,
            data: ServicingRatioData::collect([
                ServicingRatioData::from(
                    $existingServicingRatios->map->debtToEbitda,
                    $years,
                    ServicingRatioData::EBITDA_DEBT
                ),
                ServicingRatioData::from(
                    $existingServicingRatios->map->debtServiceCover,
                    $years,
                    ServicingRatioData::SERVICE_DEBT
                ),
                ServicingRatioData::from(
                    $existingServicingRatios->map->interestCover,
                    $years,
                    ServicingRatioData::INTEREST_DEBT
                ),
            ], DataCollection::class),
        );
    }

    /**
     * @param  Collection<array-key, ProposedServicingRatios>  $proposedServicingRatios
     * @param  string[]  $years
     */
    public static function fromProposedServicingRatios(Collection $proposedServicingRatios, array $years): self
    {
        return new static(
            years: $years,
            data: ServicingRatioData::collect([
                ServicingRatioData::from(
                    $proposedServicingRatios->map->debtToEbitda,
                    $years,
                    ServicingRatioData::EBITDA_DEBT
                ),
                ServicingRatioData::from(
                    $proposedServicingRatios->map->debtServiceCover,
                    $years,
                    ServicingRatioData::SERVICE_DEBT
                ),
                ServicingRatioData::from(
                    $proposedServicingRatios->map->interestCover,
                    $years,
                    ServicingRatioData::INTEREST_DEBT
                ),
            ], DataCollection::class),
        );
    }
}
