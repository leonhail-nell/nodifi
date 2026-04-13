<?php

declare(strict_types=1);

namespace App;

use App\Models\Application\Group;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Collection;

class UserPreference extends Model
{
    // default `type`
    const TYPE = 'user-preferences';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'user_preference_id';

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public static function allAccessible($user): Collection
    {
        $accessibleUsers = User::allAccessible($user);
        $accessibleUsers = $accessibleUsers->pluck('id')->toArray();

        $records = collect(self::whereHas('user', function ($query) use ($accessibleUsers) {
            $query->whereIn('id', $accessibleUsers);
        })->get());

        return $records;
    }

    public function getRelated()
    {
        return [
            'active-group' => 'activeGroup',
            'user' => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    /**
     * @return BelongsTo<Group, $this>
     */
    public function activeGroup(): BelongsTo
    {
        return $this->belongsTo(Group::class, 'active_group_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'active_group_id' => 'integer',
            'user_id' => 'integer',
        ];
    }
}
