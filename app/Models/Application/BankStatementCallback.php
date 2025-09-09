<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\BankStatements\Data\BankStatementsPayload\Payload;
use App\Models\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * @property-read string $number
 * @property-read string $title
 */
class BankStatementCallback extends Model
{
    use HasFactory;

    /** @var list<string> */
    protected $fillable = [
        'referral_code',
        'raw_data',
    ];

    protected $casts = [
        'referral_code' => 'string',
        'raw_data' => 'encrypted',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\BankStatementRequest, $this>
     */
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

    protected function number(): Attribute
    {
        return Attribute::get(fn () => Str::padLeft(
            value: (string) (($this
                ->load('bankStatementRequest.application.bankStatementRequests.callbacks')
                ->bankStatementRequest
                ?->application
                ?->bankStatementRequests
                ->flatMap->callbacks
                ->sortBy->createdAt
                ->map->id
                ->search($this->id) ?: 0) + 1),
            length: 2,
            pad: '0',
        )
        );
    }

    protected function title(): Attribute
    {
        return Attribute::get(fn () => collect([
            $this->number,
            $this->asDto()?->isCentrelink() ? 'Centrelink' : null,
            collect()
                ->merge($this->bankStatementRequest?->individuals ?: [])
                ->merge($this->bankStatementRequest?->businesses ?: [])
                ->map->display_name
                ->join(', ', ' and '),
        ])
            ->filter()
            ->values()
            ->join(' - ')
        );
    }
}
