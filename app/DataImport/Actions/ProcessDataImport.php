<?php

declare(strict_types=1);

namespace App\DataImport\Actions;

use App\DataImport\Contracts\ImportDataProvider;
use App\DataImport\Data\DataImportResult;
use App\Models\Application\Address;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Lender;
use App\Models\Crm\Individual;
use App\Models\Crm\MarketingTag;
use App\User;
use Illuminate\Support\Collection;

final readonly class ProcessDataImport
{
    public function __construct(
        private ImportIndividuals $importIndividuals,
        private ImportOrganisations $importOrganisations,
        private ImportApplications $importApplications,
        private ImportPeople $importPeople,
        private ImportBusinesses $importBusinesses,
        private ImportPurchases $importPurchases,
        private ResolveReferrers $resolveReferrers,
    ) {}

    /**
     * @param  ?\Closure(string): void  $onPhase  Called with a label before each phase starts
     */
    public function __invoke(
        ImportDataProvider $provider,
        User $user,
        Group $group,
        ?\Closure $onPhase = null,
    ): DataImportResult {
        $notify = $onPhase ?? fn () => null;

        $result = new DataImportResult();

        $individualRows = $provider->individuals();
        $applicationRows = $provider->applications();

        // Phase 1: Import CRM entities (no dependencies)
        $notify('Importing individuals...');
        $individuals = $this->importIndividuals->__invoke(
            rows: $individualRows,
            user: $user,
            group: $group,
            result: $result,
        );

        $notify('Importing organisations...');
        $organisations = $this->importOrganisations->__invoke(
            rows: $provider->organisations(),
            user: $user,
            group: $group,
            result: $result,
        );

        // Phase 1b: Sync marketing tags and addresses on individuals
        $notify('Syncing marketing tags and addresses...');
        $this->syncMarketingTags($individualRows, $individuals, $group);
        $this->syncResidentialAddresses($individualRows, $individuals);

        // Phase 2: Import applications (no dependencies on CRM entities)
        $notify('Importing applications and loans...');
        $applications = $this->importApplications->__invoke(
            rows: $applicationRows,
            user: $user,
            group: $group,
            result: $result,
        );

        // Phase 2b: Resolve lenders on application loans
        $notify('Resolving lenders...');
        $this->resolveLenders($applicationRows, $applications);

        // Phase 2c: Resolve referrers and link as introducers
        $notify('Resolving referrers...');
        $this->resolveReferrers->__invoke($applicationRows, $applications, $individuals, $organisations, $user, $group, $result);

        // Phase 3: Link people and businesses to applications (depends on phases 1 & 2)
        $notify('Linking people...');
        $this->importPeople->__invoke(
            rows: $provider->people(),
            user: $user,
            group: $group,
            individuals: $individuals,
            applications: $applications,
            result: $result,
        );

        $notify('Linking businesses...');
        $this->importBusinesses->__invoke(
            rows: $provider->businesses(),
            user: $user,
            group: $group,
            organisations: $organisations,
            applications: $applications,
            result: $result,
        );

        // Phase 4: Import purchases (depends on phase 2)
        $notify('Importing purchases...');
        $this->importPurchases->__invoke(
            rows: $provider->purchases(),
            applications: $applications,
            result: $result,
        );

        return $result;
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  Collection<string, Individual>  $individuals
     */
    private function syncMarketingTags(
        Collection $rows,
        Collection $individuals,
        Group $group,
    ): void {
        foreach ($rows as $row) {
            $tags = $row['marketing_tags'] ?? null;

            if (blank($tags)) {
                continue;
            }

            // Support both array (from mapper) and comma-separated string (from CSV)
            if (is_string($tags)) {
                $tags = array_filter(array_map('trim', explode(',', $tags)));
            }

            if (empty($tags)) {
                continue;
            }

            $ref = $row['external_reference'] ?? null;
            $individual = $individuals->get($ref);

            if (is_null($individual)) {
                continue;
            }

            $tagIds = collect($tags)->map(
                fn (string $tagName): MarketingTag => MarketingTag::firstOrCreate(
                    ['name' => $tagName, 'owning_broker_group_id' => $group->id],
                ),
            )->pluck('id');

            $individual->marketingTags()->syncWithoutDetaching($tagIds);
        }
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  Collection<string, Application>  $applications
     */
    private function resolveLenders(
        Collection $rows,
        Collection $applications,
    ): void {
        $lendersByName = Lender::all()->keyBy('name');

        foreach ($rows as $row) {
            $lenderName = $row['lender'] ?? null;

            if (blank($lenderName)) {
                continue;
            }

            $lender = $lendersByName->get(trim((string) $lenderName));

            if (is_null($lender)) {
                continue;
            }

            $ref = $row['external_reference'] ?? null;
            $application = $applications->get($ref);
            $loan = $application?->loan;

            if (is_null($loan)) {
                continue;
            }

            $updates = ['actual_lender_id' => $lender->id];

            if (filled($row['other_lender_name'] ?? null)) {
                $updates['other_lender_name'] = trim((string) $row['other_lender_name']);
            }

            $loan->forceFill($updates)->save();
        }
    }

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  Collection<string, Individual>  $individuals
     */
    private function syncResidentialAddresses(
        Collection $rows,
        Collection $individuals,
    ): void {
        foreach ($rows as $row) {
            $streetAddress = $row['street_address'] ?? null;

            if (blank($streetAddress)) {
                continue;
            }

            $ref = $row['external_reference'] ?? null;
            $individual = $individuals->get($ref);

            if (is_null($individual) || $individual->residential_address_id !== null) {
                continue;
            }

            $address = Address::forceCreate([
                'street_name' => filled($streetAddress) ? trim((string) $streetAddress) : null,
                'suburb' => filled($row['city'] ?? null) ? trim((string) $row['city']) : null,
                'state' => filled($row['state'] ?? null) ? trim((string) $row['state']) : null,
                'postcode' => filled($row['postcode'] ?? null) ? trim((string) $row['postcode']) : null,
                'country' => 'AU',
            ]);

            $individual->forceFill(['residential_address_id' => $address->id])->save();
        }
    }
}
