<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\Plenti;

use App\Models\Application\Application as ApplicationModel;
use App\Nodifi\Lenders\DataTransferObjects\SubmitApplication\PlentiSubmitApplicationRequest;
use Illuminate\Validation\Rule;

abstract class Plenti extends PlentiSubmitApplicationRequest
{
    public string $action;

    public Application $application;

    public string $definitionName;

    public int $type;

    public static function fromModel(ApplicationModel $application): self
    {
        return new static([
            'type' => 2,
            'definitionName' => static::definitionName(),
            'action' => 'RateEstimateCompleted',
            'application' => Application::fromModel($application),
        ]);
    }

    public function toArray(): array
    {
        return [
            'Action' => $this->action,
            'Application' => $this->application->toArray(),
            'DefinitionName' => $this->definitionName,
            'Type' => $this->type,
        ];
    }

    abstract protected static function definitionName(): string;

    protected static function rules(): array
    {
        return [
            'definitionName' => [
                Rule::in([
                    'personalLoanBrokerApplication',
                    'wholesaleApplication',
                ]),
            ],
        ];
    }
}
