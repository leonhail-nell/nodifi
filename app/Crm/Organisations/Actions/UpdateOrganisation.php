<?php

declare(strict_types=1);

namespace App\Crm\Organisations\Actions;

use App\Crm\Data\IntroducerData;
use App\Enums\TrustType;
use App\Jobs\Crm\SyncOrganisationWithMyCrmJob;
use App\Models\Crm\Organisation;
use App\Nodifi\Enum\Kinds;
use App\Values\AustralianPhoneNumber;

final readonly class UpdateOrganisation
{
    public function __construct() {}

    public function __invoke(
        Organisation $organisation,
        Kinds\Business $entityType,
        ?string $abn = null,
        ?string $acn = null,
        ?string $legalName = null,
        ?string $businessName = null,
        ?string $phone = null,
        ?TrustType $trustType = null,
        ?IntroducerData $introducer = null,
        bool $deferMyCrmSync = true,
    ): Organisation {
        $organisation->update([
            'kind_id' => $entityType,
            'abn' => $abn,
            'acn' => $acn,
            'legal_name' => $legalName,
            'business_name' => $businessName,
            'phone' => filled($phone) ? AustralianPhoneNumber::make($phone) : null,
            'trust_type' => $entityType->isTrust() ? $trustType : null,
            ...($introducer?->toArray() ?? []),
        ]);

        $organisation->refresh();

        $this->syncWithMyCrm($organisation, $deferMyCrmSync);

        return $organisation;
    }

    private function syncWithMyCrm(Organisation $organisation, bool $deferMyCrmSync): void
    {
        if ($deferMyCrmSync) {
            SyncOrganisationWithMyCrmJob::dispatch($organisation);

            return;
        }

        SyncOrganisationWithMyCrmJob::dispatchSync($organisation);

        $organisation->refresh();
    }
}
