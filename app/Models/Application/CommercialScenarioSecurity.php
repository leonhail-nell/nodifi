<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommercialScenarioSecurity extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [
        'id',
    ];

    protected $casts = [
        'id' => 'integer',
        'key' => 'string',
        'description' => 'string',
        'comments' => 'string',
    ];

    public function commercialScenario(): BelongsTo
    {
        return $this->belongsTo(CommercialScenario::class);
    }

    public function commercialScenarioEntity(): BelongsTo
    {
        return $this->belongsTo(CommercialScenarioEntity::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function facilities(): BelongsToMany
    {
        return $this->belongsToMany(
            related: CommercialScenarioFacility::class,
            table: 'commercial_scenario_facilities_securities',
        );
    }
}
