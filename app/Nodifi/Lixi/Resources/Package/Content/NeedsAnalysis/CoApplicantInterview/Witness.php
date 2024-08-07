<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\CoApplicantInterview;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AnzscoOccupationCode;
use App\Nodifi\Lixi\LixiDataTransferObject;

class Witness extends LixiDataTransferObject
{
    use Sequenced;

    public ?AnzscoOccupationCode $ANZSCOOccupationCode;

    public ?string $occupation;

    public ?string $x_Witness;

    public function __construct(array $parameters = [])
    {
        $parameters = $this->normalise($parameters);

        parent::__construct(array_merge($parameters, [
            'ANZSCOOccupationCode' => AnzscoOccupationCode::tryFrom(data_get($parameters, 'ANZSCOOccupationCode')),
        ]));
    }

    public function references(): array
    {
        return [
            'x_Witness',
        ];
    }
}
