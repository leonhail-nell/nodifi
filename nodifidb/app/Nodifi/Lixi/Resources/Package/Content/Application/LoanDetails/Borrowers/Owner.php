<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Borrowers;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\YesNo;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Owner extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Party;

    /** @var float|int|null */
    public $percent;

    public ?YesNo $primaryBorrower;

    public ?string $relationshipTypeCode;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'primaryBorrower' => YesNo::tryFrom(data_get($parameters, 'primaryBorrower')),
        ]));
    }
}
