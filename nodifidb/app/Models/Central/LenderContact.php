<?php

namespace App\Models\Central;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LenderContact extends Model
{
    use HasFactory;

    protected $casts = [
        'lender_id' => 'integer',
    ];

    protected $connection = 'central';

    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }
}
