<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\CoApplicantInterview;

use App\Nodifi\Lixi\Concerns\Sequenced;
use App\Nodifi\Lixi\Enum\AnzscoOccupationCode;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Witness extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $x_Witness;

    public ?AnzscoOccupationCode $ANZSCOOccupationCode;

    public ?string $occupation;

    public function __construct(array $parameters = [])
    {
        parent::__construct(array_merge($parameters, [
            'ANZSCOOccupationCode' => AnzscoOccupationCode::tryFrom(data_get($parameters, 'ANZSCOOccupationCode')),
        ]));
    }
}
