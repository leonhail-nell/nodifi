<?php

namespace App\Nodifi\Lixi\Resources\Package\Content\NeedsAnalysis\FutureCircumstances;

use App\Nodifi\Lixi\Concerns\Sequenced;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Applicant extends FlexibleDataTransferObject
{
    use Sequenced;

    public ?string $name;

    public ?string $number;

    public ?string $x_Applicant;
}
