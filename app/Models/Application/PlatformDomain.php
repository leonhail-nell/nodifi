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
 * @property-read Platform $platform
 * @property-read Group|null $group
 */
#[ObservedBy(PlatformDomainObserver::class)]
class PlatformDomain extends Model
{
    use HasFactory;
    use HasSnowflakes;

    protected $guarded = [];

    /**
     * @return BelongsTo<Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return BelongsTo<Platform, $this>
     */
    public function platform(): BelongsTo
    {
        return $this->belongsTo(Platform::class);
    }

    protected function casts(): array
    {
        return [
            'id' => 'string',
            'platform_id' => 'string',
            'group_id' => 'string',
        ];
    }
}
