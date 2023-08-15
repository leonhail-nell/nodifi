<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Documents\DataTransferObjects\Loan;
use App\Enums\CreditProposalDisclosureStatus;
use App\Models\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreditProposalDisclosure extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $casts = [
        'application_id' => 'integer',
        'lender_id' => 'integer',
        'status' => CreditProposalDisclosureStatus::class,
        'tmd_client_fit' => 'boolean',
        'referral_payment' => 'boolean',
        'referral_fee_estimate' => 'decimal:2',
        'sent_at' => 'datetime',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function lender(): BelongsTo
    {
        return $this->belongsTo(Lender::class);
    }

    public function isCurrent(): bool
    {
        return $this->status === CreditProposalDisclosureStatus::Current;
    }

    public function isVoid(): bool
    {
        return $this->status === CreditProposalDisclosureStatus::Void;
    }

    public function void(): void
    {
        $this->update(['status' => CreditProposalDisclosureStatus::Void]);
    }

    public function willBeVoid(Lender $lender, Loan $loan): bool
    {
        if ($lender->id !== $this->lender_id) {
            return true;
        }

        if ($loan->fingerprint() !== $this->fingerprint) {
            return true;
        }

        return false;
    }

    public function scopeCurrent(Builder $query): void
    {
        $query->where('status', CreditProposalDisclosureStatus::Current->name);
    }

    public function scopeVoid(Builder $query): void
    {
        $query->where('status', CreditProposalDisclosureStatus::Void->name);
    }
}
