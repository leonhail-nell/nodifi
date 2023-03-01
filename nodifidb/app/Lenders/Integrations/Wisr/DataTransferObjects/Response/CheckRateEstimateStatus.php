<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Wisr\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use App\Lenders\Integrations\Wisr\DataTransferObjects\Response\CheckRateEstimate\RateEstimate;
use App\Lenders\Integrations\Wisr\Enum\RateEstimateStatus;
use Spatie\DataTransferObject\DataTransferObject;

final class CheckRateEstimateStatus extends DataTransferObject
{
    use CastsFromSaloon;

    public bool $allowApplication;

    public ?string $applyUrl;

    public string $description;

    public ?string $disclaimer;

    public ?string $importantInformation;

    public ?int $loanId;

    public ?RateEstimate $rateEstimate;

    public RateEstimateStatus $status;

    public string $wisrApplicationId;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'status' => RateEstimateStatus::from($parameters['status']),
        ]));
    }
}
