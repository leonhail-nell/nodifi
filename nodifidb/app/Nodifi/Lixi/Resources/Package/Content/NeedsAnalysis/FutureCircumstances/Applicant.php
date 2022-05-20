<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\FutureCircumstances;

use App\Nodifi\Lixi\LixiDataTransferObject;
use App\Nodifi\Lixi\Concerns\Sequenced;

class Applicant extends LixiDataTransferObject
{
    use Sequenced;

    public ?string $name;

    public ?string $number;

    public ?string $x_Applicant;

    public function references(): array
    {
        return [
            'x_Applicant',
        ];
    }
}
