<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Authoriser extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Party;

    public ?YesNo $authorised;

    public ?YesNo $authorityVerified;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'authorised' => YesNo::tryFrom(data_get($parameters, 'authorised')),
            'authorityVerified' => YesNo::tryFrom(data_get($parameters, 'authorityVerified')),
        ]));
    }
}
