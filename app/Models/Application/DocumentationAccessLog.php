<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property string $id
 * @property string $documentation_access_key_id
 * @property string $group_id
 * @property string $accessible_groups
 * @property string $ip_address
 * @property string $user_agent
 * @property Carbon $created_at
 * @property-read DocumentationAccessKey $documentationAccessKey
 * @property-read Group $group
 */
class DocumentationAccessLog extends Model
{
    use HasFactory;
    use HasSnowflakes;

    public const UPDATED_AT = null;

    protected $guarded = [];

    /**
     * @return BelongsTo<DocumentationAccessKey, $this>
     */
    public function documentationAccessKey(): BelongsTo
    {
        return $this->belongsTo(DocumentationAccessKey::class);
    }

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'id' => 'string',
            'documentation_access_key_id' => 'string',
            'group_id' => 'string',
            'accessible_groups' => 'string',
            'ip_address' => 'string',
            'user_agent' => 'string',
        ];
    }
}
