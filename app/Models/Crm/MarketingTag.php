<?php

declare(strict_types=1);

namespace App\Models\Crm;

use App\Models\Application\Group;
use App\Models\Model;
use Database\Factories\Crm\MarketingTagFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * @property Group $owningBrokerGroup
 */
class MarketingTag extends Model
{
    /** @use HasFactory<MarketingTagFactory> */
    use HasFactory;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    /**
     * @return BelongsTo<Group, $this>
     */
    public function owningBrokerGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'owning_broker_group_id');
    }

    /**
     * @return BelongsToMany<Individual, $this>
     */
    public function individuals(): BelongsToMany
    {
        return $this
            ->belongsToMany(Individual::class, 'individual_marketing_tag')
            ->withTimestamps();
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'owning_broker_group_id' => 'string',
        ];
    }
}
