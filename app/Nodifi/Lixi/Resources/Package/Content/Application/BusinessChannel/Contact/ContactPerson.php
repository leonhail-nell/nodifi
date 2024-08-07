<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\BusinessChannel\Contact;

use App\Nodifi\Lixi\Enum\NameTitle;
use App\Nodifi\Lixi\LixiDataTransferObject;

class ContactPerson extends LixiDataTransferObject
{
    public ?string $email;

    public ?string $firstName;

    public ?NameTitle $nameTitle;

    public ?string $role;

    public ?string $surname;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'nameTitle' => NameTitle::tryFrom(data_get($parameters, 'nameTitle')),
        ]));
    }
}
