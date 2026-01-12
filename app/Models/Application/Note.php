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
use Illuminate\Support\Str;
use Mews\Purifier\Facades\Purifier;

/**
 * @property-read \App\Models\Application\Application|null $application
 * @property string|null $html_content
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
        return Attribute::make(
            get: fn ($value): ?string => is_null($value) ? null : Str::of($value)
                ->stripHtml()
                ->stripUnicode()
                ->replace("\n ", "\n")
                ->replace(" \n", "\n")
                ->toString(),
            set: fn ($value): ?string => is_null($value) ? null : Str::of($value)
                ->stripHtml()
                ->stripUnicode()
                ->toString(),
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Casts\Attribute<string|null, never>
     */
    public function htmlContent(): Attribute
    {
        return Attribute::get(fn () => is_null($this->getRawOriginal('content'))
            ? null
            : Str::squish(Purifier::clean($this->getRawOriginal('content'))),
        );
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\User, $this>
     */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublic(Builder $query): void
    {
        $query->where('public', true);
    }

    public function setHtmlContentAttribute(string $value)
    {
        $this->setRawAttributes([
            'content' => Str::squish(Purifier::clean($value)),
        ]);
    }
}
