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

/**
 * @property-read \App\Models\Application\Group $group
 * @property-read string $logo_path
 */
class ReferralHub extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    protected $guarded = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'available' => 'boolean',
        'supports_co_pilot' => 'boolean',
        'trigger_assister_submission' => 'boolean',
        'only_enterprise_accessible' => 'boolean',
        'automatically_create_default_agreement' => 'boolean',
        'loan_types' => AsEnumCollection::class.':'.ReferralHubLoanType::class,
        'states' => AsEnumCollection::class.':'.AuState::class,
        'phone' => 'string',
        'email' => 'string',
        'description' => 'string',
        'enterprise_ids' => 'array',
        'requires_credit_licensing' => 'boolean',
    ];

    public function agreements(): HasMany
    {
        return $this->hasMany(ReferralHubAgreement::class);
    }

    public function fees(): HasMany
    {
        return $this->hasMany(ReferralHubFee::class);
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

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

    public function scopeTriggerAssisterSubmission(Builder $query): void
    {
        $query->where('trigger_assister_submission', true);
    }

    public function scopeSupportsCoPilot(Builder $query): void
    {
        $query->where('supports_co_pilot', true);
    }

    public function scopeAcceptingReferrals(Builder $query, Group $group): void
    {
        $query->where('available', true)
            ->orWhereHas('agreements',
                function (Builder $query) use ($group) {
                    /**
                     * @var \App\Models\Application\ReferralHubAgreement $query
                     */
                    $query->where('group_id', $group->id)
                        ->whereHas('terms', function (Builder $query) {
                            $query->where('available', true);
                        })->active();
                }
            );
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
            /**
             * @var \App\Models\Application\ReferralHubAgreement $query
             */
            $query->whereHas('group', function (Builder $query) use ($group) {
                $query->where('id', $group->id);
            })->active();
        });
    }

    public function usesNodifiCRM(): bool
    {
        return ! $this->trigger_assister_submission
            && $this->group->usesNodifiCrm();
    }

    public function usesPsp(): bool
    {
        return ! $this->trigger_assister_submission
            && $this->group->usesPsp();
    }

    protected function logoPath(): Attribute
    {
        return Attribute::make(
            get: fn (): string => $this->group->logoPath()
        );
    }
}
