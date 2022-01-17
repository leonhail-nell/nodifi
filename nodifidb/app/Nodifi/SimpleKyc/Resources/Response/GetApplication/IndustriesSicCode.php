<?php

namespace App\Nodifi\SimpleKyc\Resources\Response\GetApplication;

use Spatie\DataTransferObject\DataTransferObject;

class IndustriesSicCode extends DataTransferObject
{
    /** @var \App\Nodifi\SimpleKyc\Resources\Response\GetApplication\SICCode[] */
    public array $SICCode;

    public function __construct(array $parameters)
    {
        $parameters['SICCode'] = $this->normaliseSicCode(data_get($parameters, 'SICCode'));

        parent::__construct($parameters);
    }

    private function normaliseSicCode(array $SICCode): array
    {
        // Sometimes the API returns an array of SICCodes, and sometimes it returns a
        // single SICCode object. Normalise so that we always have a nested array.
        if (isset($SICCode['Code'])) {
            $SICCode = [$SICCode];
        }

        return $SICCode;
    }
}
