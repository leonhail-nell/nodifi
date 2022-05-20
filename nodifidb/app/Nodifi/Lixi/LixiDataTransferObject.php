<?php

namespace App\Nodifi\Lixi;

use Spatie\DataTransferObject\FlexibleDataTransferObject;

abstract class LixiDataTransferObject extends FlexibleDataTransferObject
{
    public function references(): array
    {
        return [];
    }

    public function toNodifi(): array
    {
        return $this->parseNodifi($this->all());
    }

    protected function parseNodifi(array $array): array
    {
        foreach ($array as $key => $value) {
            if ($value instanceof LixiDataTransferObject) {
                $array[$key] = $value->toNodifi();

                continue;
            }

            if (! is_array($value)) {
                continue;
            }

            $array[$key] = $this->parseNodifi($value);
        }

        return $array;
    }
}
