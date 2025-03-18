<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Income;

use App\MyCRM\Data\Income\IncomeData;
use App\MyCRM\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

class CreateIncomeRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(
        protected IncomeData $data,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/contact/financials/income';
    }

    /**
     * @return array<string, mixed>
     */
    protected function defaultBody(): array
    {
        return $this->data->toArray();
    }
}
