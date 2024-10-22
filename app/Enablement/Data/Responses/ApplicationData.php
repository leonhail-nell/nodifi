<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\ApplicationForms\AssetsAndLiabilities\Data\Responses\IndexData;
use App\ApplicationForms\References\Data\Responses\ReferenceData;
use App\Data\Data;
use App\Enablement\Data\Responses\Expenses\GeneralExpenseData;
use App\Models\Application\Application;
use App\Nodifi\Support\PartTree\PartTree;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ApplicationData extends Data
{
    public function __construct(
        public string $id,
        /** @var \App\Enablement\Data\Responses\ApplicantData[] $applicants */
        public array $applicants,
        public GeneralExpenseData $generalExpenses,
        public IndexData $assetsLiabilities,
        /** @var \App\ApplicationForms\References\Data\Responses\ReferenceData[] $references */
        public array $references,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            id: $application->id,
            applicants: PartTree::make($application)
                ->people()
                ->map(ApplicantData::fromPerson(...))
                ->all(),
            generalExpenses: GeneralExpenseData::fromApplication($application),
            assetsLiabilities: IndexData::fromApplication($application),
            references: $application->references->map(ReferenceData::fromReference(...))->all(),
        );
    }
}
