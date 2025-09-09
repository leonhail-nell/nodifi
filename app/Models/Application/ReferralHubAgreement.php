<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use App\Nodifi\MakeFile\pdf\Concerns\GeneratesPdfUrl;
use App\User;
use Carbon\CarbonInterface;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read \App\Models\Application\ReferralHub $referralHub
 * @property-read \App\Models\Application\Group $group
 * @property-read \App\Models\Application\ReferralHubAgreementTerms $terms
 * @property-read string|null $document_url
 * @property-read \Carbon\CarbonImmutable|null $terminated_at
 * @property-read \Carbon\CarbonImmutable|null $executed_at
 * @property-read \Carbon\CarbonImmutable|null $deleted_at
 */
class ReferralHubAgreement extends Model
{
    use GeneratesPdfUrl;
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    protected $guarded = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'group_id' => 'string',
        'created_by_id' => 'string',
        'executed_by_id' => 'string',
        'terminated_by_id' => 'string',
        'executed_at' => 'datetime',
        'terminated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function executedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\ReferralHubAgreementFee, $this>
     */
    public function fees(): HasMany
    {
        return $this->hasMany(ReferralHubAgreementFee::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\ReferralHub, $this>
     */
    public function referralHub(): BelongsTo
    {
        return $this->belongsTo(ReferralHub::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function terminatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\ReferralHubAgreementTerms, $this>
     */
    public function terms(): BelongsTo
    {
        return $this->belongsTo(ReferralHubAgreementTerms::class, 'referral_hub_agreement_terms_id');
    }

    public function scopeForHubAndGroup(Builder $query, ReferralHub $hub, Group $group): void
    {
        $query
            ->where('referral_hub_id', $hub->id)
            ->where('group_id', $group->id);
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereNotNull('executed_at')
            ->whereNull('terminated_at')
            ->whereNull('deleted_at');
    }

    public function scopeActiveWhen(Builder $query, CarbonInterface $referralCreated): void
    {
        $query->where(fn ($query) => $query
            ->whereNull('deleted_at')
            ->where('executed_at', '<=', $referralCreated)
            ->where(fn ($query) => $query
                ->where('terminated_at', '>=', $referralCreated)
                ->orWhereNull('terminated_at')
            )
        );
    }

    public function isActive(): bool
    {
        return filled($this->executed_at)
            && is_null($this->terminated_at)
            && is_null($this->deleted_at);
    }

    public function isTerminated(): bool
    {
        return filled($this->executed_at)
            && filled($this->terminated_at)
            && is_null($this->deleted_at);
    }

    public function isPending(): bool
    {
        return is_null($this->executed_at)
            && is_null($this->terminated_at)
            && is_null($this->deleted_at);
    }

    protected function documentUrl(): Attribute
    {
        return Attribute::get(fn () => filled($this->document_path)
                ? self::fileUrl($this->document_path)
                : null
        );
    }
}
