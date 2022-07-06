<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\Application\LoanDetails;

use App\Nodifi\Lixi\Concerns\ParsesDates;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Illuminate\Support\Carbon;

class BulkReduction extends LixiDataTransferObject
{
    use ParsesDates;

    /** @var float|int|null */
    public $amount;

    public ?Carbon $estimatedDate;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'estimatedDate' => $this->parseDate(data_get($parameters, 'estimatedDate')),
        ]));
    }
}
