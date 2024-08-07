<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\ProposedRepayment;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Authoriser extends LixiDataTransferObject
{
    use Sequenced;

    public ?YesNo $authorised;

    public ?YesNo $authorityVerified;

    public ?string $x_Party;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'authorised' => YesNo::tryFrom(data_get($parameters, 'authorised')),
            'authorityVerified' => YesNo::tryFrom(data_get($parameters, 'authorityVerified')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Party',
        ];
    }
}
