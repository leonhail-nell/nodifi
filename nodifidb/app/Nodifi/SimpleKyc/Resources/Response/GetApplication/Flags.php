<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

class Flags extends FlexibleDataTransferObject
{
    public string $descriptor;

    public int $flagGrade;

    public string $msg;

    public string $nodeName;

    public int $relevance;

    /** @var int[] */
    public array $ids;

    public int $depth;

    public float $bo;

    public function __construct(array $parameters)
    {
        $parameters['bo'] = (float) $parameters['bo'];

        parent::__construct($parameters);
    }
}
