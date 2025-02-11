<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums\CommercialLending\DebtServicingMethod;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommercialScenario extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'description',
        'security_comments',
        'proposed_credit_conditions',
        'proposed_pricing',
        'recommendations',
        'debt_servicing_method',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'application_id' => 'string',
        'debt_servicing_method' => DebtServicingMethod::class,
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function commercialScenarioEntities(): HasMany
    {
        return $this->hasMany(CommercialScenarioEntity::class);
    }

    public function businesses(): BelongsToMany
    {
        return $this->belongsToMany(Business::class);
    }

    public function commercialScenarioSecurities(): HasMany
    {
        return $this->hasMany(CommercialScenarioSecurity::class);
    }
}
