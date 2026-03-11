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

    protected $casts = [
        'id' => 'integer',
        'business_id' => 'string',
        'person_id' => 'string',
        'document_collection_request_id' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Person, $this>
     */
    public function person(): BelongsTo
    {
        return $this->belongsTo(
            related: Person::class
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Business, $this>
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(
            related: Business::class
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\DocumentCollectionRequest, $this>
     */
    public function documentCollectionRequest(): BelongsTo
    {
        return $this->belongsTo(
            related: DocumentCollectionRequest::class
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\DocumentCollectionDocument, $this>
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

    protected function displayName(): Attribute
    {
        return Attribute::get(fn () => match (true) {
            $this->isForPerson() => $this->person?->display_name ?: '',
            $this->isForBusiness() => $this->business?->display_name ?: '',
            default => '',
        });
    }
}
