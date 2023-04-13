<?php

namespace App\Models\Central;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HemLenderFamilySituation extends Model
{
    use HasFactory;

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
