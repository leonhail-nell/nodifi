<?php

declare(strict_types=1);

namespace App\DataImport\Actions;

use App\Crm\Enums\IntroducerAgreementType;
use App\Crm\Enums\IntroducerCategory;
use App\DataImport\Concerns\ExtractsRowValues;
use App\DataImport\Data\DataImportResult;
use App\DataImport\Enums\OrganisationType;
use App\DataImport\Enums\TrustType;
use App\Models\Application\Group;
use App\Models\Crm\Organisation;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Collection;

final readonly class ImportOrganisations
{
    use ExtractsRowValues;

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @return Collection<string, Organisation> Keyed by external_reference
     */
    public function __invoke(
        Collection $rows,
        User $user,
        Group $group,
        DataImportResult $result,
    ): Collection {
        /** @var Collection<string, Organisation> */
        $organisations = collect();

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            $externalReference = self::string($row, 'external_reference');

            if (blank($externalReference)) {
                $result->addError('Organisations', $rowNumber, 'external_reference is required.');

                continue;
            }

            $entityType = OrganisationType::toKind($row['type'] ?? null);

            if (is_null($entityType)) {
                $result->addError('Organisations', $rowNumber, 'type is required and must be Company, Partnership, or Trust.');

                continue;
            }

            try {
                try {
                    $phone = filled($row['phone'] ?? null)
                        ? AustralianPhoneNumber::make(trim((string) $row['phone']))
                        : null;
                } catch (\Throwable) {
                    $phone = null;
                }

                $organisation = Organisation::updateOrCreate(
                    [
                        'owning_broker_group_id' => $group->id,
                        'external_id' => $externalReference,
                    ],
                    [
                        'owning_user_id' => $user->id,
                        'kind_id' => $entityType->value,
                        'legal_name' => self::string($row, 'legal_name'),
                        'business_name' => self::string($row, 'business_name'),
                        'abn' => self::string($row, 'abn'),
                        'acn' => self::string($row, 'acn'),
                        'phone' => $phone,
                        'website' => self::string($row, 'website'),
                        'email' => self::string($row, 'email'),
                        'trust_type' => $entityType->isTrust() ? TrustType::fromLabel($row['trust_type'] ?? null) : null,
                        'abn_registration_date' => self::date($row, 'abn_registration_date'),
                        'gst_registration_date' => self::date($row, 'gst_registration_date'),
                        'introducer_agreement_type' => IntroducerAgreementType::tryFrom($row['introducer_agreement_type'] ?? ''),
                        'introducer_category' => IntroducerCategory::tryFrom($row['introducer_category'] ?? ''),
                        'introducer_other_category' => self::string($row, 'introducer_other_category'),
                        'introducer_primary_email' => self::string($row, 'introducer_primary_email'),
                        'introducer_secondary_email' => self::string($row, 'introducer_secondary_email'),
                        'introducer_bank_acount_name' => self::string($row, 'introducer_bank_account_name'),
                        'introducer_bank_acount_bsb' => self::string($row, 'introducer_bank_account_bsb'),
                        'introducer_bank_acount_number' => self::string($row, 'introducer_bank_account_number'),
                    ],
                );

                $organisations->put($externalReference, $organisation);
                $result->organisationsCreated++;
            } catch (\Throwable $e) {
                $result->addError('Organisations', $rowNumber, "Failed to create organisation: {$e->getMessage()}");
            }
        }

        return $organisations;
    }
}
