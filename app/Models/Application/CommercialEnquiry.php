<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums\CommercialLending\ConductRating;
use App\Models\Concerns\CastsEnums;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

/**
 * @property-read \Illuminate\Support\Collection<int, \App\Models\Application\Lender> $all_other_lenders
 */
class CommercialEnquiry extends Model
{
    use CastsEnums;
    use HasFactory;
    use HasSnowflakes;

    protected $touches = ['application'];

    /** @var list<string> */
    protected $fillable = [
        'initial_requirements',
        'customer_background',
        'business_strategy',
        'management_experience',
        'number_of_employees',
        'tenure_with_primary_bank',
        'ato_conduct',
        'financial_conduct',
        'primary_bank_id',
        'other_bank',
        'other_lenders',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'primary_bank_id' => 'string',
        'initial_requirements' => 'string',
        'customer_background' => 'string',
        'business_strategy' => 'string',
        'management_experience' => 'string',
        'number_of_employees' => 'integer',
        'tenure_with_primary_bank' => 'integer',
        'ato_conduct' => ConductRating::class,
        'financial_conduct' => ConductRating::class,
        'other_bank' => 'string',
        'other_lenders' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Lender, $this>
     */
    public function primaryBank(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\Lender, $this>
     */
    public function alternativeLenders(): BelongsToMany
    {
        return $this->belongsToMany(Lender::class);
    }

    public function primaryBankName(): string
    {
        return $this->primaryBank?->name ?: $this->other_bank ?: '';
    }

    protected function allOtherLenders(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => $this->alternativeLenders
                ->when(json_decode($attributes['other_lenders'] ?: ''), function (Collection $lenders, array $otherLenders) {
                    return collect($otherLenders)->map(fn ($lender) => Lender::make([
                        'name' => $lender,
                    ]))->merge($lenders);
                })
        );
    }
}
