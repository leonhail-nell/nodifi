<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\PurposeOfApplication as PurposeOfApplicationEnum;
use App\Nodifi\Lixi\LixiDataTransferObject;

class PurposeOfApplication extends LixiDataTransferObject
{
    use Sequenced;

    /** @var float|int|null */
    public $amount;

    public ?string $description;

    public ?PurposeOfApplicationEnum $purpose;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'purpose' => PurposeOfApplicationEnum::tryFrom(data_get($parameters, 'purpose')),
        ]));
    }
}
