<?php

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Collection;

class Term extends Model
{
    use HasFactory;
    use HasSnowflakes;

    public const string DOCUMENTS_COLLECTION_TERM_SLUG = 'document-collection-terms-of-use-and-privacy-policy';

    public const string BID_DOCUMENT_MANUALLY_SIGNED_SLUG = 'bid-document-manually-signed';

    public const string PRIVACY_MANUALLY_SIGNED_SLUG = 'privacy-manually-signed';

    public const string PRIVACY_AND_CREDIT_GUIDE_QUOTE_MANUALLY_SIGNED_SLUG = 'privacy-and-credit-guide-quote-manually-signed';

    protected const FOREIGN_KEY_NAME = 'term_id';

    /** @var list<string> */
    protected $fillable = [
        'slug',
        'description',
        'content',
    ];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'slug' => 'string',
        'description' => 'string',
        'content' => 'string',
    ];

    public static function getRelated()
    {
        return [
            'termGroups' => 'term-groups',
        ];
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public function scopeForGroup($query, string $groupSlug): ?Collection
    {
        return $query->whereHas('termGroups', fn ($q) => $q->where('slug', $groupSlug))->get();
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany<\App\Models\Application\TermGroup, $this>
     */
    public function termGroups(): BelongsToMany
    {
        return $this->belongsToMany(TermGroup::class, 'term_term_group');
    }
}
