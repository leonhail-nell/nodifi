<?php

namespace App\Models\Application;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class UserSetting extends Model
{
    protected $fillable = [
        'settingable_id',
        'settingable_type',
        'bid',
        'b2b',
        'locked_rate',
        'can_submit_app_own',
        'can_submit_app_others',
        'can_select_app_owner_own',
        'can_select_app_owner_others',
        'attach_to_users_on_applications_created',
        'attach_to_users_on_applications_updated',
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                                      => 'integer',
        'settingable_id'                          => 'integer',
        'settingable_type'                        => 'string',
        'bid'                                     => 'integer',
        'b2b'                                     => 'integer',
        'locked_rate'                             => 'integer',
        'can_submit_app_own'                      => 'integer',
        'can_submit_app_others'                   => 'integer',
        'can_select_app_owner_own'                => 'integer',
        'can_select_app_owner_others'             => 'integer',
        'attach_to_users_on_applications_created' => 'integer',
        'attach_to_users_on_applications_updated' => 'integer',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'bid' => 0,
        'b2b' => 0,
    ];

    static $excludeFromSchemaAttributes = [
        'settingable_type'
    ];

    // default `type`
    const TYPE = 'user-settings';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'user_setting_id';

    /*
     * ****************************************
     ! PLEASE ADD NEW RELATIONSHIP IN getRelated Function
     'relationshipName' => 'relationship-name'
     * ****************************************
     */
    public function getRelated()
    {
        return [
            'owner' => null
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public function owner()
    {
        return $this->morphTo('settingable');
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public static function allAccessible($user): Collection
    {
        $records = collect([]);

        if ( is_null($user) ) return $records;

        if ($user->canRead('organisation', self::TYPE)) {
            $users = $user->organisation->users->pluck('id')->toArray();
        }

        else if ($user->canRead('group', self::TYPE)) {

            $groups = $user->groups()->pluck('id')->toArray();
            $users = Resources::getClass('users')::ofGroups($groups)->pluck('id')->toArray();
        }

        else if ($user->canRead('own', self::TYPE)) {
            $users = [$user->id];
        }

        $records = $records->merge(self::where('settingable_type', 'users')->where(function($query) use ($users) {
            $query->whereIn('settingable_id', $users);
        })->get());

        return $records;
    }
}
