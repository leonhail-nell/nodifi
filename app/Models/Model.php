<?php

namespace App\Models;

use App\Models\Concerns\SerialisesDates;
use Illuminate\Database\Eloquent\Model as BaseModel;

/**
 * @method array<string, string|null> getRelated()
 */
class Model extends BaseModel
{
    use SerialisesDates;

    public function hasKey(mixed $key): bool
    {
        return $this->getKey() === $key;
    }
}
