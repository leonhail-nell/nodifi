<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\UpdateEstimateOfferApplication\Request;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\UpdateEstimateOfferApplication\Result;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class UpdateEstimateOfferApplication extends FlexibleDataTransferObject
{
    use CastsFromSaloon;

    public ?Request $request;

    public ?Result $result;

    public bool $success;
}
