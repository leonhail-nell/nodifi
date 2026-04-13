<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property-read string $display_name
 */
class DocumentCollectionSubject extends Model
{
    use HasFactory;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
    ];

    /**
     * @return BelongsTo<Person, $this>
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(
            related: Person::class
        );
    }

    /**
     * @return BelongsTo<Business, $this>
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(
            related: Business::class
        );
    }

    /**
     * @return BelongsTo<DocumentCollectionRequest, $this>
     */
    public function documentCollectionRequest(): BelongsTo
    {
        return $this->belongsTo(
            related: DocumentCollectionRequest::class
        );
    }

    /**
     * @return HasMany<DocumentCollectionDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(
            related: DocumentCollectionDocument::class
        );
    }

    public function isForBusiness(?Business $business = null): bool
    {
        if (filled($business)) {
            return $this->business_id === $business->id;
        }

        return filled($this->business_id);
    }

    public function isForPerson(?Person $person = null): bool
    {
        if (filled($person)) {
            return $this->person_id === (string) $person->id;
        }

        return filled($this->person_id);
    }

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'business_id' => 'string',
            'person_id' => 'string',
            'document_collection_request_id' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    protected function displayName(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            $this->isForPerson() => $this->person?->display_name ?: '',
            $this->isForBusiness() => $this->business?->display_name ?: '',
            default => '',
        });
    }
}
