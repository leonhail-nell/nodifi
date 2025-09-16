<?php

namespace App\Models;

use App\Models\Concerns\SerialisesDates;
use Illuminate\Database\Eloquent\Model as BaseModel;

class Model extends BaseModel
{
    use SerialisesDates;

    public function hasKey(mixed $key): bool
    {
        return $this->getKey() === $key;
    }
}
