<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\DocumentCollection\Enums\DocumentType;
use App\Models\Concerns\StoresFiles;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentCollectionFile extends Model
{
    use HasFactory;
    use StoresFiles;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $casts = [
        'id' => 'integer',
        'document_collection_request_id' => 'integer',
        'person_id' => 'string',
        'business_id' => 'string',
        'type' => DocumentType::class,
        'custom_name' => 'string',
        'box_id' => 'string',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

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
     * @param  DocumentType  $type  The document type of the uploaded file.
     * @param  string|null  $name  If the document type is `Custom`, we can supply the name of the custom document so we can filter on that also.
     */
    public function isType(DocumentType $type, ?string $name = null): bool
    {
        return $type === $this->type && (
            $this->type !== DocumentType::Custom ||
            $this->custom_name === $name
        );
    }

    public function isForSubject(DocumentCollectionSubject $subject): bool
    {
        return $this->person_id === $subject->person_id
            && $this->business_id === $subject->business_id;
    }
}
