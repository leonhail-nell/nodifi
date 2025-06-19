<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\BankStatements\Data\BankStatementsPayload\Payload;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankStatementCallback extends Model
{
    use HasFactory;

    protected $fillable = [
        'referral_code',
        'raw_data',
    ];

    protected $casts = [
        'referral_code' => 'string',
        'raw_data' => 'encrypted',
    ];

    public function asDto(): ?Payload
    {
        return filled($this->raw_data)
            ? Payload::fromPayload(json_decode($this->raw_data, true))
            : null;
    }

    public function bankStatementRequest(): BelongsTo
    {
        return $this->belongsTo(BankStatementRequest::class);
    }
}
