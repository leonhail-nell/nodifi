<?php

declare(strict_types=1);

namespace App\Quotes\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class QuoteLender extends Model
{
    public function quoteLenderVariables(): HasMany
    {
        return $this->hasMany(QuoteLenderVariable::class);
    }
}
