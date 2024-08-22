<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Blade;
use Date;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ReferralHubAgreementTerms extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    public function referralHub(): ?BelongsTo
    {
        return $this->belongsTo(ReferralHub::class);
    }

    public function agreements(): HasMany
    {
        return $this->hasMany(ReferralHubAgreement::class);
    }

    public function rendered(Group $broker, Group $referrer): string
    {
        return Blade::render($this->content, [
            'currentDate' => Date::now()->format('d/m/Y'),
            'brokerEntityName' => $broker->name,
            'brokerAbn' => $broker->abn ?: 'N/A',
            'brokerAddress' => $broker->address ?: 'N/A',
            'brokerEmailAddress' => $broker->email ?: 'N/A',
            'brokerState' => $broker->state?->full() ?: 'N/A',
            'referrerEntityName' => $referrer->name,
            'referrerAbn' => $referrer->abn ?: 'N/A',
            'referrerLegalName' => $referrer->legal_name ?: $referrer->name,
        ]);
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
