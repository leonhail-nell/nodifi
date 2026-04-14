<?php

declare(strict_types=1);

namespace App\DataImport\Actions;

use App\DataImport\Concerns\ExtractsRowValues;
use App\DataImport\Data\DataImportResult;
use App\DataImport\Enums\Gender;
use App\Models\Application\Group;
use App\Models\Crm\Individual;
use App\User;
use App\Values\AustralianPhoneNumber;
use Illuminate\Support\Collection;

final readonly class ImportIndividuals
{
    use ExtractsRowValues;

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @return Collection<string, Individual> Keyed by external_reference
     */
    public function __invoke(
        Collection $rows,
        User $user,
        Group $group,
        DataImportResult $result,
    ): Collection {
        /** @var Collection<string, Individual> */
        $individuals = collect();

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            $externalReference = self::string($row, 'external_reference');

            if (blank($externalReference)) {
                $result->addError('Individuals', $rowNumber, 'external_reference is required.');

                continue;
            }

            if (blank($row['first_name'] ?? null)) {
                $result->addError('Individuals', $rowNumber, 'first_name is required.');

                continue;
            }

            if (blank($row['last_name'] ?? null)) {
                $result->addError('Individuals', $rowNumber, 'last_name is required.');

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

                $individual = Individual::updateOrCreate(
                    [
                        'owning_broker_group_id' => $group->id,
                        'external_id' => $externalReference,
                    ],
                    [
                        'owning_user_id' => $user->id,
                        'first_name' => self::string($row, 'first_name'),
                        'middle_name' => self::string($row, 'middle_name'),
                        'last_name' => self::string($row, 'last_name'),
                        'preferred_name' => self::string($row, 'preferred_name'),
                        'email' => self::string($row, 'email'),
                        'phone' => $phone,
                        'date_of_birth' => self::date($row, 'date_of_birth'),
                        'gender' => Gender::toNodifiValue($row['gender'] ?? null),
                        'is_sole_trader' => self::boolean($row, 'is_sole_trader'),
                        'abn' => self::string($row, 'abn'),
                        'business_name' => self::string($row, 'business_name'),
                    ],
                );

                $individuals->put($externalReference, $individual);
                $result->individualsCreated++;
            } catch (\Throwable $e) {
                $result->addError('Individuals', $rowNumber, "Failed to create individual: {$e->getMessage()}");
            }
        }

        return $individuals;
    }
}
