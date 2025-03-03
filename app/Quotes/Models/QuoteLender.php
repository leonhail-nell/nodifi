<?php

declare(strict_types=1);

namespace App\Quotes\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteLender extends Model
{
    protected $connection = 'quotes';

    protected $guarded = [];

    public function quoteLenderVariable()
    {
        return $this->hasMany(QuoteLenderVariable::class);
    }
}
