<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read array<array-key, string> $metadata
 */
class InsightsKnowledgeBaseDocument extends Model
{
    use SoftDeletes;

    public $incrementing = false;

    protected $primaryKey = 'hash_id';

    protected $keyType = 'string';

    protected $guarded = [];

    public function contentFilePath(string $prefix): string
    {
        return $prefix."/{$this->hash_id}.txt";
    }

    public function metadataFilePath(string $prefix): string
    {
        return $prefix."/{$this->hash_id}.txt.metadata.json";
    }

    protected function metadata(): Attribute
    {
        return Attribute::get(
            fn () => collect($this->getAttributes())
                ->except(['id', 'hash_id', 'content', 'created_at', 'updated_at', 'deleted_at'])
                ->toArray()
        );
    }
}
