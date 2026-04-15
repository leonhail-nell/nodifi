<?php

declare(strict_types=1);

namespace App\Quotes\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;

class QuoteLender extends Model
{
    /**
     * @return HasMany<QuoteLenderVariable, $this>
     */
    public function quoteLenderVariables(): HasMany
    {
        return $this->hasMany(QuoteLenderVariable::class);
    }
}
