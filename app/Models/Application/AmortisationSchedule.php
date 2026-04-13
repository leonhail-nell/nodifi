<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Calculators\StructuredPayments\Data\ScheduledPayment;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AmortisationSchedule extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = ['id'];

    /**
     * @return BelongsTo<Calculator, $this>
     */
    public function calculator(): BelongsTo
    {
        return $this->belongsTo(Calculator::class);
    }

    public function toScheduledPayment(): ScheduledPayment
    {
        return ScheduledPayment::fromAmortisationSchedule($this);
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
            'calculator_id' => 'string',
            'payment_date' => 'date:d/m/Y',
            'period' => 'int',
            'principal' => 'double',
            'interest' => 'double',
            'remaining_principal' => 'double',
            'running_balance' => 'double',
            'amount' => 'double',
            'additional_payment_amount' => 'double',
            'additional_payment_includes_regular' => 'bool',
        ];
    }
}
