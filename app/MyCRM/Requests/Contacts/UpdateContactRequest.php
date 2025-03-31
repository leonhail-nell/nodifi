<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

use App\MyCRM\Data\Contacts\Entities\UpdateEntityData;
use App\MyCRM\Data\Contacts\People\UpdatePersonData;
use App\MyCRM\Request;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\HasTimeout;

abstract class UpdateContactRequest extends Request implements HasBody
{
    use HasJsonBody;
    use HasTimeout;

    protected Method $method = Method::PATCH;

    public function __construct(
        protected int $id,
        protected UpdatePersonData|UpdateEntityData $data,
    ) {}

    protected function defaultBody(): array
    {
        return $this->data->toArray();
    }
}
