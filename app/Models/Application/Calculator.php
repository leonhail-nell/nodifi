<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Calculators\CalculatorType;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read string|null $name
 */
class Calculator extends Model
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;

    protected $casts = [
        'id' => 'string',
        'person_id' => 'string',
        'business_id' => 'string',
        'type' => CalculatorType::class,
        'input' => 'json',
    ];

    protected $guarded = [];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function person(): BelongsTo
    {
        return $this->belongsTo(Person::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->person?->name ?: $this->business?->name
        );
    }
}
