<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\BankStatements\Data\BankStatementsPayload\Payload;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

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

    public function bankStatementRequest(): BelongsTo
    {
        return $this->belongsTo(BankStatementRequest::class);
    }

    public function asDto(): ?Payload
    {
        return filled($this->raw_data)
            ? Payload::fromPayload(json_decode($this->raw_data, true))
            : null;
    }

    public function storageDirectory(): string
    {
        throw_if(
            is_null($this->getKey()),
            new RuntimeException('A `BankStatementCallback` must be persisted to resolve a storage directory!'),
        );

        return "/bank-statement-callbacks/{$this->getKey()}";
    }
}
