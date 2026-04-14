<?php

declare(strict_types=1);

namespace App\DataImport\Actions;

use App\Crm\Actions\SavePersonFromIndividual;
use App\DataImport\Concerns\ExtractsRowValues;
use App\DataImport\Data\DataImportResult;
use App\DataImport\Enums\Gender;
use App\DataImport\Enums\PartRole;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\Models\Application\Person;
use App\Models\Crm\Individual;
use App\Nodifi\Support\AddApplicationPart\AddApplicationPart;
use App\User;
use App\Values\AustralianPhoneNumber;
use Carbon\Carbon;
use Illuminate\Support\Collection;

final readonly class ImportPeople
{
    use ExtractsRowValues;

    public function __construct(
        private SavePersonFromIndividual $savePerson,
    ) {}

    /**
     * @param  Collection<int, array<string, mixed>>  $rows
     * @param  Collection<string, Individual>  $individuals  Pre-created individuals from Individuals sheet
     * @param  Collection<string, Application>  $applications
     */
    public function __invoke(
        Collection $rows,
        User $user,
        Group $group,
        Collection $individuals,
        Collection $applications,
        DataImportResult $result,
    ): void {
        /** @var Collection<string, Person> */
        $createdPeople = collect();

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2;

            $appRef = self::extractReference($row['application_external_reference'] ?? '');

            if (blank($appRef)) {
                $result->addError('People', $rowNumber, 'application_external_reference is required.');

                continue;
            }

            $application = $applications->get($appRef);

            if (is_null($application)) {
                $result->addError('People', $rowNumber, "Application '{$appRef}' not found.");

                continue;
            }

            $role = PartRole::toKind($row['role'] ?? null);

            if (is_null($role)) {
                $result->addError('People', $rowNumber, 'role is required and must be a valid role type.');

                continue;
            }

            try {
                $indRef = self::extractReference($row['individual_external_reference'] ?? '');
                $individual = filled($indRef)
                    ? $individuals->get($indRef)
                    : $this->createInlineIndividual($row, $user, $group, $individuals, $result, $rowNumber);

                if (is_null($individual)) {
                    $result->addError('People', $rowNumber, filled($indRef)
                        ? "Individual '{$indRef}' not found."
                        : 'Could not create individual — first_name and last_name are required.');

                    continue;
                }

                $entityKey = "{$application->id}:ind:{$individual->id}";
                $person = $createdPeople->get($entityKey);

                if (is_null($person)) {
                    $person = $this->savePerson->__invoke(
                        individual: $individual,
                        application: $application,
                    );
                    $createdPeople->put($entityKey, $person);
                }

                $target = $application->loan;

                if ($target !== null) {
                    AddApplicationPart::make($application)
                        ->add($person)
                        ->to($target)
                        ->as($role)
                        ->save();
                }

                $result->peopleLinked++;
            } catch (\Throwable $e) {
                $result->addError('People', $rowNumber, "Failed to link person: {$e->getMessage()}");
            }
        }
    }

    /**
     * Create an Individual from inline row data when no external_reference is provided.
     *
     * @param  array<string, mixed>  $row
     * @param  Collection<string, Individual>  $individuals  Mutated to include the new individual
     */
    private function createInlineIndividual(
        array $row,
        User $user,
        Group $group,
        Collection $individuals,
        DataImportResult $result,
        int $rowNumber,
    ): ?Individual {
        if (blank($row['first_name'] ?? null) || blank($row['last_name'] ?? null)) {
            return null;
        }

        try {
            $phone = filled($row['phone'] ?? null)
                ? AustralianPhoneNumber::make(trim((string) $row['phone']))
                : null;
        } catch (\Throwable) {
            $phone = null;
        }

        $individual = Individual::create([
            'owning_user_id' => $user->id,
            'owning_broker_group_id' => $group->id,
            'first_name' => trim((string) $row['first_name']),
            'middle_name' => filled($row['middle_name'] ?? null) ? trim((string) $row['middle_name']) : null,
            'last_name' => trim((string) $row['last_name']),
            'preferred_name' => filled($row['preferred_name'] ?? null) ? trim((string) $row['preferred_name']) : null,
            'email' => filled($row['email'] ?? null) ? trim((string) $row['email']) : null,
            'phone' => $phone,
            'date_of_birth' => filled($row['date_of_birth'] ?? null) ? Carbon::parse($row['date_of_birth']) : null,
            'gender' => Gender::toNodifiValue($row['gender'] ?? null),
        ]);

        $result->individualsCreated++;

        return $individual;
    }
}
