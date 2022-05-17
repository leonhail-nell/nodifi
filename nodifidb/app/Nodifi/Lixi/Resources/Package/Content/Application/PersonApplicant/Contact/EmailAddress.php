<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ContactEmailType;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class EmailAddress extends FlexibleDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?ContactEmailType $emailType;

    public ?string $email;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'emailType' => ContactEmailType::tryFrom(data_get($parameters, 'emailType')),
        ]));
    }
}
