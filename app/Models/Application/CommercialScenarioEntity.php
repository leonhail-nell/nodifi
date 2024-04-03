<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Data\CommercialScenarios\FacilityData;
use App\Data\CommercialScenarios\SecurityData;
use App\Models\Model;
use App\Nodifi\Support\PartTree\PartTree;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\LaravelData\DataCollection;

class CommercialScenarioEntity extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    protected $fillable = [
        'facilities',
        'securities',
    ];

    protected $casts = [
        'id' => 'string',
        'commercial_scenario_id' => 'string',
        'business_id' => 'string',
        'securities' => DataCollection::class.':'.SecurityData::class.',default',
        'facilities' => DataCollection::class.':'.FacilityData::class.',default',
    ];

    public function commercialScenario(): BelongsTo
    {
        return $this->belongsTo(CommercialScenario::class);
    }

    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function isInPartTree(): bool
    {
        return PartTree::make($this->commercialScenario->application)->has($this->business);
    }
}
