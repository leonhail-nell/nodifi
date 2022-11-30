<?php

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HemLenderFamilySituation extends Model
{
    protected $connection = 'central';

    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    public function hemFamilySituation(): BelongsTo
    {
        return $this->belongsTo(HemFamilySituation::class);
    }
}
