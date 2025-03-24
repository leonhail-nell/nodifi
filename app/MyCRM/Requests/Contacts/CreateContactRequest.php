<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

use App\MyCRM\Data\Contacts\Entities\CreateEntityData;
use App\MyCRM\Data\Contacts\People\CreatePersonData;
use App\MyCRM\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;

abstract class CreateContactRequest extends Request implements HasBody
{
    use HasJsonBody;

    protected Method $method = Method::POST;

    public function __construct(protected CreatePersonData|CreateEntityData $data) {}

    protected function defaultBody(): array
    {
        return $this->data->toArray();
    }
}
