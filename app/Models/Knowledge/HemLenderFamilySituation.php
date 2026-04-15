<?php

declare(strict_types=1);

namespace App\Models\Knowledge;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HemLenderFamilySituation extends Model
{
    use HasFactory;

    /**
     * @return BelongsTo<Lender, $this>
     */
    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    /**
     * @return BelongsTo<HemFamilySituation, $this>
     */
    public function hemFamilySituation(): BelongsTo
    {
        return $this->belongsTo(HemFamilySituation::class);
    }
}
