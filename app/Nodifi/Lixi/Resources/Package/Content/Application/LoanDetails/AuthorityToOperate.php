<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Enum\MethodOfOperation;
use App\Nodifi\Lixi\LixiDataTransferObject;

class AuthorityToOperate extends LixiDataTransferObject
{
    public ?MethodOfOperation $methodOfOperation;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'methodOfOperation' => MethodOfOperation::tryFrom(data_get($parameters, 'methodOfOperation')),
        ]));
    }
}
