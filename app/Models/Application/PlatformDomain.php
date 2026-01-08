<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use App\Observers\Application\PlatformDomainObserver;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property string $domain
 * @property-read \App\Models\Application\Platform $platform
 * @property-read \App\Models\Application\Group|null $group
 */
#[ObservedBy(PlatformDomainObserver::class)]
class PlatformDomain extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    protected $casts = [
        'id' => 'string',
        'platform_id' => 'string',
        'group_id' => 'string',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Platform, $this>
     */
    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }
}
