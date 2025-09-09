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
use Illuminate\Database\Eloquent\Casts\Attribute;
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
#[LodataString(name: 'subject', source: 'subject')]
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

    /** @var list<string> */
    protected $fillable = [
        'id',
        'application_id',
        'created_by_id',
        'content',
        'subject',
        'public',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Application, $this>
     */
    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }

    public function content(): Attribute
    {
        // Strips html + emojis and surrogate pairs out due to field not supported with the utf8mb3 character set
        return Attribute::set(fn ($value): ?string => is_string($value)
            ? preg_replace(
                '/[\x{10000}-\x{10FFFF}]/u',
                '',
                str_replace(
                    ['<br>', '<br/>'],
                    "\n",
                    strip_tags($value, ['<br>', '<br/>'])
                )
            )
            : $value
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublic(Builder $query): void
    {
        $query->where('public', true);
    }
}
