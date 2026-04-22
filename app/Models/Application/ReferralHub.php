<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Enums\AuState;
use App\Enums\ReferralHubs\ReferralHubLoanType;
use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\AsEnumCollection;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;

/**
 * @property-read Group $group
 * @property-read string $logo_path
 * @property Collection<array-key, ReferralHubLoanType>|null $loan_types
 */
class ReferralHub extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    protected $guarded = [];

    /**
     * @return HasMany<ReferralHubAgreement, $this>
     */
    public function agreements(): HasMany
    {
        return $this->hasMany(ReferralHubAgreement::class);
    }

    /**
     * @return HasMany<ReferralHubFee, $this>
     */
    public function fees(): HasMany
    {
        return $this->hasMany(ReferralHubFee::class);
    }

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return HasMany<ReferralHubAgreementTerms, $this>
     */
    public function terms(): HasMany
    {
        return $this->hasMany(ReferralHubAgreementTerms::class);
    }

    public function toggleAvailability(): self
    {
        $this->update([
            'available' => ! $this->available,
        ]);

        return $this;
    }

    public function syncReferralHubLoanTypes(): self
    {
        $this->update([
            'loan_types' => $this->fees->pluck('loan_type')->unique()->values(),
        ]);

        return $this;
    }

    public function scopeSupportsCoPilot(Builder $query): void
    {
        $query->where('supports_co_pilot', true);
    }

    public function scopeAcceptingReferrals(Builder $query): void
    {
        $query->where('available', true);
    }

    public function scopeOpenForNewAgreements(Builder $query): void
    {
        $query->where('open_for_new_agreements', true);
    }

    public function scopeInOperatingStates(Builder $query, Group $group): void
    {
        $query->where(function (Builder $query) use ($group) {
            $group->operatingStates()->each(
                fn (AuState $state) => $query->orWhereJsonContains('states', $state)
            );
        });
    }

    public function scopeAutomaticallyCreateDefaultAgreement(Builder $query): void
    {
        $query->where('automatically_create_default_agreement', true);
    }

    public function scopeForEnterpriseId(Builder $query, Group $group): void
    {
        $query->when($group->enterprise_id,
            fn (Builder $query) => $query->whereJsonContains('enterprise_ids', $group->enterprise_id)
        );
    }

    public function scopeOnlyEnterpriseAccessible(Builder $query): void
    {
        $query->where('only_enterprise_accessible', true);
    }

    public function scopeWithActiveAgreementForGroup(Builder $query, Group $group): void
    {
        $query->whereHas('agreements', function (Builder $query) use ($group) {
            /** @var \Illuminate\Database\Eloquent\Builder<ReferralHubAgreement> $query */
            $query->whereHas('group', function (Builder $query) use ($group) {
                $query->where('id', $group->id);
            })->active();
        });
    }

    public function usesNodifiCRM(): bool
    {
        return $this->group->usesNodifiCrm();
    }

    public function usesPsp(): bool
    {
        return $this->group->usesPsp();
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
            'available' => 'boolean',
            'open_for_new_agreements' => 'boolean',
            'supports_co_pilot' => 'boolean',
            'only_enterprise_accessible' => 'boolean',
            'automatically_create_default_agreement' => 'boolean',
            'loan_types' => AsEnumCollection::class.':'.ReferralHubLoanType::class,
            'states' => AsEnumCollection::class.':'.AuState::class,
            'phone' => 'string',
            'email' => 'string',
            'description' => 'string',
            'enterprise_ids' => 'array',
            'requires_credit_licensing' => 'boolean',
            'priority' => 'integer',
            'enterprise_receives_notifications' => 'boolean',
        ];
    }

    protected function logoPath(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->group->logoPath()
        );
    }
}
