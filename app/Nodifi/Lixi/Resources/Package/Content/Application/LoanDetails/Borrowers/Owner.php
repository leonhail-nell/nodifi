<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails\Borrowers;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\YesNo;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Owner extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $percent;

    public ?YesNo $primaryBorrower;

    public ?string $relationshipTypeCode;

    public ?string $x_Party;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'primaryBorrower' => YesNo::tryFrom(data_get($parameters, 'primaryBorrower')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Party',
        ];
    }
}
