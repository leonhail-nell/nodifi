<?php

declare(strict_types=1);

namespace App\Enablement\Quotes\Data\Responses;

use App\ApplicationForms\PreferencesAndPriorities\Data\Responses\PreferencesAndPrioritiesData;
use App\Data\Data;
use App\Models\Application\ApplicationQuote;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LenderComparisonData extends Data
{
    public function __construct(
        public readonly string $id,
        public readonly bool $showPreferencesAndPriorities,
        public readonly PreferencesAndPrioritiesData $preferencesAndPriorities,
    ) {}

    public static function fromApplicationQuote(ApplicationQuote $applicationQuote): self
    {
        if (is_null($applicationQuote->lenderComparison) || is_null($applicationQuote->application)) {
            throw new RuntimeException(sprintf(
                'Cannot create `LenderComparisonData` from application quote `%s` as it is missing data.',
                $applicationQuote->id,
            ));
        }

        return new self(
            id: $applicationQuote->lenderComparison->id,
            showPreferencesAndPriorities: $applicationQuote->application->applicant_type?->isPerson() ?? false,
            preferencesAndPriorities: PreferencesAndPrioritiesData::fromApplication($applicationQuote->application),
        );
    }
}
