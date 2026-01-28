<?php

declare(strict_types=1);

namespace App\Models\Application;

use App\Models\Model;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Str;

/**
 * @property string $id
 * @property string $group_id
 * @property string $name
 * @property string $key
 * @property array<int, string> $allowed_groups
 * @property bool $active
 * @property \Illuminate\Support\Carbon|null $expires_at
 * @property \Illuminate\Support\Carbon $created_at
 * @property \Illuminate\Support\Carbon $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 * @property-read \App\Models\Application\Group $group
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Application\DocumentationAccessLog> $accessLogs
 */
class DocumentationAccessKey extends Model
{
    use HasFactory;
    use HasSnowflakes;
    use SoftDeletes;

    protected $guarded = [];

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'group_id' => 'string',
        'name' => 'string',
        'key' => 'string',
        'allowed_groups' => 'array',
        'active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    /**
     * @var list<string>
     */
    protected $hidden = [
        'key',
    ];

    protected static function booted(): void
    {
        static::creating(function (DocumentationAccessKey $key) {
            // Auto-generate ULID base58 key (22 chars)
            $key->key ??= Str::substr(Str::ulid()->toBase58(), 0, 22);
        });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo<\App\Models\Application\Group, $this>
     */
    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany<\App\Models\Application\DocumentationAccessLog, $this>
     */
    public function accessLogs(): HasMany
    {
        return $this->hasMany(DocumentationAccessLog::class);
    }

    public function isValid(): bool
    {
        if (! $this->active) {
            return false;
        }

        // null expires_at = evergreen
        if (is_null($this->expires_at)) {
            return true;
        }

        return $this->expires_at->isFuture();
    }

    public function canAccessGroup(string $groupName): bool
    {
        if (! $this->isValid()) {
            return false;
        }

        // Empty allowed_groups = no access
        if (empty($this->allowed_groups)) {
            return false;
        }

        return in_array($groupName, $this->allowed_groups, true);
    }

    /**
     * Log an access to the documentation using this key.
     *
     * @param  string  $accessibleGroups  The Scramble documentation group name(s) that were accessible (e.g., "Beta", "Beta,Experimental")
     */
    public function logAccess(string $accessibleGroups): void
    {
        $ipAddress = request()->ip();

        // Check for duplicate log within last 5 seconds (same key + IP)
        $hasRecentLog = $this->accessLogs()->where([
            'ip_address' => $ipAddress,
            ['created_at', '>=', Date::now()->subSeconds(5)],
        ])->exists();

        // If recent log exists, don't create duplicate
        if ($hasRecentLog) {
            return;
        }

        $log = $this->accessLogs()->make([
            'accessible_groups' => $accessibleGroups,
            'ip_address' => $ipAddress,
            'user_agent' => request()->userAgent(),
        ]);

        $log->group()->associate($this->group);
        $log->save();
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('active', true);
    }

    public function scopeValid(Builder $query): void
    {
        $query
            ->where('active', true)
            ->where(function (Builder $query) {
                $query
                    ->whereNull('expires_at')
                    ->orWhere('expires_at', '>', Date::now());
            });
    }
}
