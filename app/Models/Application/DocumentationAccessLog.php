<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $id
 * @property string $documentation_access_key_id
 * @property string $group_id
 * @property string $accessible_groups
 * @property string $ip_address
 * @property string $user_agent
 * @property \Illuminate\Support\Carbon $created_at
 * @property-read \App\Models\Application\DocumentationAccessKey $documentationAccessKey
 * @property-read \App\Models\Application\Group $group
 */
class DocumentationAccessLog extends Model
{
    use HasFactory;
    use HasSnowflakes;

    public const UPDATED_AT = null;

    protected $guarded = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'documentation_access_key_id' => 'string',
        'group_id' => 'string',
        'accessible_groups' => 'string',
        'ip_address' => 'string',
        'user_agent' => 'string',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\DocumentationAccessKey, $this>
     */
    public function documentationAccessKey(): BelongsTo
    {
        return $this->belongsTo(DocumentationAccessKey::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
}
