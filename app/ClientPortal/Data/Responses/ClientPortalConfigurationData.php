<?php

declare(strict_types=1);

namespace App\ClientPortal\Data\Responses;

use App\BankStatements\Data\SubjectData;
use App\Data\Data;
use App\Models\Application\Person;
use App\Models\Application\Reference;
use App\Nodifi\Support\PartTree\PartTree;
use RuntimeException;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class ClientPortalConfigurationData extends Data
{
    public function __construct(
        public bool $factFindEnabled,
        /** @var \App\ClientPortal\Data\Responses\BankStatementRequestData[] $existingRequests */
        public array $existingRequests,
        /** @var \App\BankStatements\Data\SubjectData[] $entities */
        public array $entities,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            $person->fact_find_enabled,
            $person->bankStatementRequests
                ->reject(fn ($request) => $request->is_expired || $request->is_revoked)
                ->map(BankStatementRequestData::fromBankStatementRequest(...))
                ->values()
                ->all(),
            PartTree::make($person->application ?? throw new RuntimeException('Person has no application'))
                ->entities()
                ->reject(fn ($entity) => $entity instanceof Reference)
                ->map(SubjectData::fromPartTreeEntity(...))
                ->all(),
        );
    }
}
