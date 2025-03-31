<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

use App\MyCRM\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

abstract class UpdateContactSegmentationRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::PUT;

    /**
     * @param  string[]  $categories
     */
    public function __construct(
        protected int $id,
        protected array $categories,
    ) {}

    protected function defaultBody(): array
    {
        return [
            'categories' => $this->categories,
        ];
    }
}
