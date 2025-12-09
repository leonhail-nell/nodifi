<?php

declare(strict_types=1);

namespace App\Scramble;

use Dedoc\Scramble\Support\Generator\Operation as BaseOperation;

class Operation extends BaseOperation
{
    public array $callbacks = [];

    public function addCallback(string $name, Operation $operation)
    {
        $this->callbacks[$name] = $operation;

        return $this;
    }

    public function toArray(): array
    {
        $result = parent::toArray();

        if (count($this->callbacks) > 0) {
            foreach ($this->callbacks as $name => $callback) {
                $result['callbacks'][$name] = $callback->toArray();
            }
        }

        return $result;
    }
}
