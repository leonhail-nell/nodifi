<?php

namespace App\Models\Application;

use App\Http\Helpers\JsonApi\Resources;
use Illuminate\Database\Eloquent\Model;

class UserSetting extends Model
{
    protected $fillable = [
        'settingable_id',
        'settingable_type',
        'bid',
        'b2b'
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'id'                               => 'integer',
        'settingable_id'                   => 'integer',
        'settingable_type'                 => 'string',
        'bid'                              => 'integer',
        'b2b'                              => 'integer'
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

    public static function filterToLevel($authUser, $query, $hasBasePermissions)
    {
        /**
         * note:
         * * Get all guest app regardless of app group (since guest users don't have groups)
         */
        if (is_null($authUser) && $hasBasePermissions('read', 'guest')) {
            $resourceIds = self::where('settingable_type', 'users')->whereNull('settingable_id')->pluck('id')->toArray();
        }
        else if ($authUser)
        {
            if ($authUser->canRead('organisation', self::TYPE)) {
                $users = $authUser->organisation->users->pluck('id')->toArray();
            }

            else if ($authUser->canRead('group', self::TYPE)) {

                $groups = $authUser->groups()->pluck('id')->toArray();
                $users = Resources::getClass('users')::ofGroups($groups, true);
            }

            else if ($authUser->canRead('own', self::TYPE)) {
                $users = [$authUser->id];
            }

            $resourceIds = self::where('settingable_type', 'users')->where(function($query) use ($users) {
                $query->whereIn('settingable_id', $users);
            })->pluck('id')->toArray();
        }

        return $query->whereIn('id', array_unique($resourceIds));
    }
}
