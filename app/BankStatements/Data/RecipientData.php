<?php

declare(strict_types=1);

namespace App\BankStatements\Data;

use App\Data\Data;
use App\Enablement\Enums\IndividualDetailsStatus;
use App\Models\Application\Person;
use Illuminate\Support\Collection;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class RecipientData extends Data
{
    /**
     * @param  \Illuminate\Support\Collection<array-key, \App\BankStatements\Data\ExistingRequestData>  $existingRequests
     */
    public function __construct(
        public string $id,
        public string $name,
        public string $phone,
        public string $email,
        public bool $hasValidPrivacyStatement,
        /** @var \Illuminate\Support\Collection<array-key, \App\BankStatements\Data\ExistingRequestData> $existingRequests */
        public Collection $existingRequests,
    ) {}

    public static function fromPerson(Person $person): self
    {
        return new self(
            id: $person->id,
            name: $person->display_name,
            phone: $person->mobile_phone ?: '',
            email: $person->email ?: '',
            hasValidPrivacyStatement: $person->privacy_disclosure_status === IndividualDetailsStatus::Signed,
            existingRequests: $person->bankStatementRequests->map(ExistingRequestData::fromBankStatementRequest(...)),
        );
    }
}
