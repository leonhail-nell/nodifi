<?php

declare(strict_types=1);

namespace App\DataImport\Actions;

use App\Crm\Actions\SaveBusinessFromOrganisation;
use App\DataImport\Concerns\ExtractsRowValues;
use App\DataImport\Data\DataImportResult;
use App\DataImport\Enums\OrganisationType;
use App\DataImport\Enums\PartRole;
use App\DataImport\Enums\TrustType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use App\Values\AustralianPhoneNumber;
use Carbon\Carbon;
use Illuminate\Support\Collection;

final readonly class ImportBusinesses
{
    use ExtractsRowValues;

    public function __construct(
        private SaveBusinessFromOrganisation $saveBusiness,
    ) {}

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  Collection<string, Organisation>  $organisations  Pre-created organisations from Organisations sheet
     * @param  Collection<string, Application>  $applications
     */
    public function __invoke(
        Collection $rows,
        User $user,
        Group $group,
        Collection $organisations,
        Collection $applications,
        DataImportResult $result,
    ): void {
        /** @var Collection<string, Business> */
        $createdBusinesses = collect();

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            $appRef = self::extractReference($row['application_external_reference'] ?? '');

            if (blank($appRef)) {
                $result->addError('Businesses', $rowNumber, 'application_external_reference is required.');

                continue;
            }

            $application = $applications->get($appRef);

            if (is_null($application)) {
                $result->addError('Businesses', $rowNumber, "Application '{$appRef}' not found.");

                continue;
            }

            $role = PartRole::toKind($row['role'] ?? null);

            if (is_null($role)) {
                $result->addError('Businesses', $rowNumber, 'role is required and must be a valid role type.');

                continue;
            }

            try {
                $orgRef = self::extractReference($row['organisation_external_reference'] ?? '');
                $organisation = filled($orgRef)
                    ? $organisations->get($orgRef)
                    : $this->createInlineOrganisation($row, $user, $group, $organisations, $result, $rowNumber);

                if (is_null($organisation)) {
                    $result->addError('Businesses', $rowNumber, filled($orgRef)
                        ? "Organisation '{$orgRef}' not found."
                        : 'Could not create organisation — type is required.');

                    continue;
                }

                $entityKey = "{$application->id}:org:{$organisation->id}";
                $business = $createdBusinesses->get($entityKey);

                if (is_null($business)) {
                    $business = $this->saveBusiness->__invoke(
                        organisation: $organisation,
                        application: $application,
                    );
                    $createdBusinesses->put($entityKey, $business);
                }

                $target = $application->loan;

                if ($target !== null) {
                    AddApplicationPart::make($application)
                        ->add($business)
                        ->to($target)
                        ->as($role)
                        ->save();
                }

                $result->businessesLinked++;
            } catch (\Throwable $e) {
                $result->addError('Businesses', $rowNumber, "Failed to link business: {$e->getMessage()}");
            }
        }
    }

    /**
     * Create an Organisation from inline row data when no external_reference is provided.
     *
     * @param  array<string, mixed>  $row
     * @param  Collection<string, Organisation>  $organisations  Mutated to include the new organisation
     */
    private function createInlineOrganisation(
        array $row,
        User $user,
        Group $group,
        Collection $organisations,
        DataImportResult $result,
        int $rowNumber,
    ): ?Organisation {
        $entityType = OrganisationType::toKind($row['type'] ?? null);

        if (is_null($entityType)) {
            return null;
        }

        try {
            $phone = filled($row['phone'] ?? null)
                ? AustralianPhoneNumber::make(trim((string) $row['phone']))
                : null;
        } catch (\Throwable) {
            $phone = null;
        }

        $organisation = Organisation::create([
            'owning_user_id' => $user->id,
            'owning_broker_group_id' => $group->id,
            'kind_id' => $entityType->value,
            'legal_name' => filled($row['legal_name'] ?? null) ? trim((string) $row['legal_name']) : null,
            'business_name' => filled($row['business_name'] ?? null) ? trim((string) $row['business_name']) : null,
            'abn' => filled($row['abn'] ?? null) ? trim((string) $row['abn']) : null,
            'acn' => filled($row['acn'] ?? null) ? trim((string) $row['acn']) : null,
            'phone' => $phone,
            'website' => filled($row['website'] ?? null) ? trim((string) $row['website']) : null,
            'trust_type' => $entityType->isTrust() ? TrustType::fromLabel($row['trust_type'] ?? null) : null,
            'abn_registration_date' => filled($row['abn_registration_date'] ?? null) ? Carbon::parse($row['abn_registration_date']) : null,
            'gst_registration_date' => filled($row['gst_registration_date'] ?? null) ? Carbon::parse($row['gst_registration_date']) : null,
        ]);

        $result->organisationsCreated++;

        return $organisation;
    }
}
