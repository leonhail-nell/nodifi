<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response;

use App\Concerns\CastsFromSaloon;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateQuoteApplication\Request;
use App\Lenders\Integrations\MoneyPlace\DataTransferObjects\Response\EstimateQuoteApplication\Result;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

final class EstimateQuoteApplication extends FlexibleDataTransferObject
{
    use CastsFromSaloon;

    public Request $request;

    public Result $result;

    public bool $success;
}
