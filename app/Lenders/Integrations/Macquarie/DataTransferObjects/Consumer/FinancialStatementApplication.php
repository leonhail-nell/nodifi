<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Macquarie\DataTransferObjects\Consumer;

use App\Http\Helpers\DataHelpers;
use App\Lenders\Integrations\Macquarie\Enum\ApplicationType;
use App\Lenders\Integrations\Macquarie\Enum\MaritalStatus;
use App\Models\Application\Application;
use Spatie\DataTransferObject\DataTransferObject;

final class FinancialStatementApplication extends DataTransferObject
{
    public ?ApplicationType $applicationType;

    public MaritalStatus $maritalStatus;

    public int $numDependents;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'applicationType' => ApplicationType::tryFrom($parameters['applicationType']),
            'maritalStatus' => MaritalStatus::from($parameters['maritalStatus']),
        ]));
    }

    public static function fromApplication(Application $application): self
    {
        $person = $application->getPrimaryPerson();

        return new self([
            'applicationType' => ApplicationType::fromNodifi($application->calculation->application_type),
            'maritalStatus' => MaritalStatus::fromNodifi($person->marital_status),
            'numDependents' => $person->number_of_dependants,
        ]);
    }

    public function toArray(): array
    {
        return DataHelpers::arrayKeysToCase(array_merge(array_of_strings(parent::toArray())), 'snake');
    }
}
