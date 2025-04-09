<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Application\Contracts\FamResource;
use App\Models\Model;
use App\User;
use App\Webhooks\Observers\NoteObserver;
use Flat3\Lodata\Attributes\LodataBoolean;
use Flat3\Lodata\Attributes\LodataIdentifier;
use Flat3\Lodata\Attributes\LodataInt64;
use Flat3\Lodata\Attributes\LodataString;
use Flat3\Lodata\Attributes\LodataTypeIdentifier;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property-read \App\Models\Application\Application $application
 * @property-read \App\User $createdBy
 */
#[ObservedBy(NoteObserver::class)]
#[LodataIdentifier('Notes')]
#[LodataTypeIdentifier('Note')]
#[LodataString(name: 'id', key: true, computed: true)]
#[LodataInt64(name: 'application_id', source: 'application_id')]
#[LodataInt64(name: 'created_by_id', source: 'created_by_id')]
#[LodataString(name: 'content', source: 'content')]
#[LodataBoolean(name: 'public', source: 'public')]
class Note extends Model implements FamResource
{
    use HasFactory;
    use HasUuids;
    use SoftDeletes;

    public $casts = [
        'id' => 'string',
        'public' => 'bool',
    ];

    protected $fillable = [
        'id',
        'application_id',
        'created_by_id',
        'content',
        'public',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublic(Builder $query): void
    {
        $query->where('public', true);
    }
}
