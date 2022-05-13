<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\MethodOfOperation;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class AuthorityToOperate extends FlexibleDataTransferObject
{
    public ?MethodOfOperation $methodOfOperation;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'methodOfOperation' => MethodOfOperation::tryFrom(data_get($parameters, 'methodOfOperation')),
        ]));
    }
}
