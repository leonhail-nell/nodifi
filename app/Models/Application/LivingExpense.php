<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Casts\Money;
use App\Enums\LivingExpenseType;
use App\Nodifi\Enum\Values\Frequency;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property \App\Nodifi\Enum\Values\Frequency $frequency
 * @property-read \App\Nodifi\Money\Money $monthly_amount
 */
class LivingExpense extends Model
{
    use HasSnowflakes;
    use HasFactory;
    use SoftDeletes;

    protected $casts = [
        'id' => 'string',
        'expense_id' => 'string',
        'type' => LivingExpenseType::class,
        'frequency' => 'string',
        'amount' => Money::class,
    ];

    protected $fillable = [
        'type',
        'amount',
        'frequency',
    ];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    protected function frequency(): Attribute
    {
        return Attribute::make(
            get: fn (string $value) => Frequency::from($value),
            set: fn (Frequency $value) => $value->value,
        );
    }

    protected function monthlyAmount(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->amount->normaliseFrequency(
                current: $this->frequency,
                new: Frequency::monthly()
            )
        );
    }
}
