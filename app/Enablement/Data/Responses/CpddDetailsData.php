<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use App\Models\Application\Application;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class CpddDetailsData extends Data
{
    public function __construct(
        public LenderDetailsData $primaryLender,
        public ClientPreferencesData $clientPreferences,
        public string $priorities,
        public string $recommendationReason,
        public bool $documentSent,
    ) {}

    public static function fromApplication(Application $application): self
    {
        return new self(
            primaryLender: LenderDetailsData::fromLoan($application->loan()->firstOrFail()),
            clientPreferences: ClientPreferencesData::fromLoan($application->loan()->firstOrFail()),
            priorities: $application->creditProposalDisclosure?->priorities ?? '',
            recommendationReason: $application->creditProposalDisclosure?->tmd_client_recommendation_reason ?? '',
            documentSent: $application->creditProposalDisclosure?->isSent() ?? false,
        );
    }
}
