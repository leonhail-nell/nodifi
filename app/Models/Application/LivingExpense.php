<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Casts;
use App\Enums\LivingExpenseType;
use App\Nodifi\Enum\Values\Frequency;
use App\Nodifi\Money\Money;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property Frequency $frequency
 * @property-read Money $monthly_amount
 */
class LivingExpense extends Model
{
    use HasFactory;
    use HasSnowflakes;

    /** @var list<string> */
    protected $fillable = [
        'type',
        'amount',
        'frequency',
    ];

    /**
     * @return BelongsTo<Expense, $this>
     */
    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    public function isType(LivingExpenseType ...$types): bool
    {
        return in_array($this->type, $types);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'expense_id' => 'string',
            'type' => LivingExpenseType::class,
            'frequency' => 'string',
            'amount' => Casts\Money::class,
        ];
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
            get: fn () => $this->amount?->normaliseFrequency(
                current: $this->frequency,
                new: Frequency::monthly()
            ) ?: Money::make(0)
        );
    }
}
