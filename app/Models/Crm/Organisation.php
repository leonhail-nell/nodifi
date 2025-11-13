<?php

declare(strict_types=1);

namespace App\Models\Crm;

use App\Models\Application\Group;
use App\Models\Application\Kind;
use App\Models\Application\Part;
use App\Models\Model;
use App\Values\AustralianPhoneNumber;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property \App\Models\Application\Group $owningBrokerGroup
 */
class Organisation extends Model
{
    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<\Database\Factories\Crm\OrganisationFactory> */
    use HasFactory;

    use HasSnowflakes;
    use SoftDeletes;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'string',
        'owning_broker_group_id' => 'string',
        'kind_id' => 'string',
        'phone' => AustralianPhoneNumber::class,
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function owningBrokerGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'owning_broker_group_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Kind, $this>
     */
    public function kind(): BelongsTo
    {
        return $this->belongsTo(Kind::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Part, $this>
     */
    public function parentParts(): MorphMany
    {
        return $this->morphMany(Part::class, 'child_partable');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany<\App\Models\Application\Part, $this>
     */
    public function childParts(): MorphMany
    {
        return $this->morphMany(Part::class, 'parent_partable');
    }
}
