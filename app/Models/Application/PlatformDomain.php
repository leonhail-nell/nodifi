<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property-read \App\Models\Application\Platform $platform
 * @property-read \App\Models\Application\Group|null $group
 */
class PlatformDomain extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $connection = 'app';

    protected $guarded = [];

    protected $casts = [
        'id' => 'string',
        'platform_id' => 'string',
        'group_id' => 'string',
    ];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}
