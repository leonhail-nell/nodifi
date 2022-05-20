<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\PurposeOfApplication;

class PurposeOfApplication extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $amount;

    public ?string $description;

    public ?PurposeOfApplication $purpose;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'purpose' => PurposeOfApplication::tryFrom(data_get($parameters, 'purpose')),
        ]));
    }
}
