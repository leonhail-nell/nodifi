<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\PersonApplicant\Contact;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Concerns\UniquelyIdentified;
use App\Nodifi\Lixi\Enum\ContactEmailType;
use App\Nodifi\Lixi\LixiDataTransferObject;

class EmailAddress extends LixiDataTransferObject
{
    use Sequenced;
    use UniquelyIdentified;

    public ?string $email;

    public ?ContactEmailType $emailType;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'emailType' => ContactEmailType::tryFrom(data_get($parameters, 'emailType')),
        ]));
    }
}
