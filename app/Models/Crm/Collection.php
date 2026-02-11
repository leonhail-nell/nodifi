<?php

declare(strict_types=1);

namespace App\Models\Crm;

use App\Models\Application\Group;
use App\Models\Concerns\ConfiguresLogsActivity;
use App\Models\Concerns\HasScratchpad;
use App\Models\Model;
use App\Nodifi\Money\Money;
use App\User;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Date;
use Spatie\Activitylog\Traits\LogsActivity;

/**
 * @property \App\Models\Application\Group $owningBrokerGroup
 * @property \App\User|null $owner
 * @property-read bool $is_archived
 */
class Collection extends Model
{
    use ConfiguresLogsActivity;

    /** @use \Illuminate\Database\Eloquent\Factories\HasFactory<\Database\Factories\Crm\CollectionFactory> */
    use HasFactory;

    use HasScratchpad;
    use HasSnowflakes;
    use LogsActivity;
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
        'owning_user_id' => 'string',
        'archived_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function owningBrokerGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'owning_broker_group_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owning_user_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Crm\Individual, $this>
     */
    public function individualMembers(): BelongsToMany
    {
        return $this
            ->belongsToMany(Individual::class, 'collection_individuals')
            ->withTimestamps();
    }

    public function totalWonLoans(): int
    {
        return $this
            ->individualMembers
            ->sum(fn (Individual $individual) => $individual->wonApplicationsAsApplicant()->count());
    }

    public function numberOfEnquiries(): int
    {
        return $this
            ->individualMembers
            ->sum(fn (Individual $individual) => $individual->numberOfEnquiries());
    }

    public function totalLending(): Money
    {
        return $this
            ->individualMembers
            ->map(fn (Individual $individual) => $individual->totalLending())
            ->reduce(fn (Money $carry, Money $individualTotalLending) => $carry->add($individualTotalLending), Money::make(0));
    }

    public function totalCommission(): Money
    {
        return $this
            ->individualMembers
            ->map(fn (Individual $individual) => $individual->totalCommission())
            ->reduce(fn (Money $carry, Money $individualTotalCommission) => $carry->add($individualTotalCommission), Money::make(0));
    }

    public function activeLoans(): int
    {
        return $this
            ->individualMembers
            ->sum(fn (Individual $individual) => $individual->activeLoans());
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Application>
     */
    public function notWonApplicationsFromMembersAsApplicant(): \Illuminate\Support\Collection
    {
        return $this
            ->individualMembers
            ->flatMap(fn (Individual $individual) => $individual->notWonApplicationsAsApplicant());
    }

    /**
     * @return \Illuminate\Support\Collection<\App\Models\Application\Loan>
     */
    public function wonLoansFromMembersAsApplicant(): \Illuminate\Support\Collection
    {
        return $this
            ->individualMembers
            ->flatMap(fn (Individual $individual) => $individual->wonLoansAsApplicant());
    }

    public function archive(): void
    {
        if (! $this->is_archived) {
            $this->update(['archived_at' => Date::now()]);
        }
    }

    public function unarchive(): void
    {
        $this->update(['archived_at' => null]);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<bool, never>
     */
    protected function isArchived(): Attribute
    {
        return Attribute::get(fn () => filled($this->archived_at));
    }
}
