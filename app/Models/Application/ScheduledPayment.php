<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Casts\Money;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class ScheduledPayment extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [
        'id',
    ];

    /**
     * @return BelongsTo<Loan, $this>
     */
    public function loan(): BelongsTo
    {
        return $this->belongsTo(Loan::class);
    }

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'period' => 'integer',
            'date' => 'date:Y-m-d',
            'payment_amount' => Money::class,
            'plus_regular_payment' => 'boolean',
        ];
    }
}
