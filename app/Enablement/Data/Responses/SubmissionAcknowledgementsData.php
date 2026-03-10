<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Enablement\Data\TermData;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\DataCollection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class SubmissionAcknowledgementsData extends Data
{
    public function __construct(
        #[DataCollectionOf(TermData::class)]
        public DataCollection $acknowledgements,
    ) {}

    public static function fromTerms(DataCollection $terms): self
    {
        return new self(
            acknowledgements: TermData::collect($terms, DataCollection::class),
        );
    }
}
