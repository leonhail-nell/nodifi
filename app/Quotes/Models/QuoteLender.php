<?php

declare(strict_types=1);

namespace App\Quotes\Models;

class QuoteLender extends Model
{
    protected $guarded = [];

    public function quoteLenderVariable()
    {
        return $this->hasMany(QuoteLenderVariable::class);
    }
}
