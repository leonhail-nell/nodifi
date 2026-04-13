<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\DocumentCollection\Enums\DocumentType;
use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentCollectionDocument extends Model
{
    use HasFactory;

    protected $guarded = [
        'id',
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    /**
     * @return BelongsTo<DocumentCollectionSubject, $this>
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(
            related: DocumentCollectionSubject::class
        );
    }

    public function isType(DocumentType $type): bool
    {
        return $this->type === $type;
    }

    protected function casts(): array
    {
        return [
            'id' => 'integer',
            'document_collection_subject_id' => 'integer',
            'type' => DocumentType::class,
            'name' => 'string',
            'description' => 'string',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }
}
