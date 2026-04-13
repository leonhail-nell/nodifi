<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use App\ReferralHubs\Actions\Agreement\GetDataForReferralHubAgreementTerms;
use Blade;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property string $id
 */
class ReferralHubAgreementTerms extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    public function referralHub(): ?BelongsTo
    {
        return $this->belongsTo(ReferralHub::class);
    }

    /**
     * @return HasMany<ReferralHubAgreement, $this>
     */
    public function agreements(): HasMany
    {
        return $this->hasMany(ReferralHubAgreement::class);
    }

    public function rendered(ReferralHub $broker, Group $referrer): string
    {
        return Blade::render(
            $this->content,
            app(GetDataForReferralHubAgreementTerms::class)->__invoke($broker, $referrer)
        );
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
        ];
    }

    protected function scopeAvailable(Builder $query): void
    {
        $query->where('available', true);
    }

    protected function scopeMostRecent(Builder $query): void
    {
        $query
            ->latest()
            ->available();
    }

    protected function scopeDefault(Builder $query): void
    {
        $query
            ->mostRecent()
            ->whereNull('referral_hub_id');
    }
}
