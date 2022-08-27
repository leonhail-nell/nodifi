<?php

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LenderFacet extends Model
{
    protected $connection = 'central';

    protected $guarded = [];

    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }
}
