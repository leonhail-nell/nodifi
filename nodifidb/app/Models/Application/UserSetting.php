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
        'assister',
        'locked_rate',
        'locked_discount',
        'can_submit_app_own',
        'can_submit_app_others',
        'can_select_app_owner_own',
        'can_select_app_owner_others',
        'attach_to_users_on_applications_created',
        'attach_to_users_on_applications_updated',
        'can_select_application',
        'can_select_quote',
        'can_select_tnf',
        'can_select_scenario',
        'can_select_app_consumer_asset',
        'can_select_app_consumer_personal',
        'can_select_app_commercial_asset',
        'can_select_app_commercial_funding',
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
        'assister'                                => 'integer',
        'locked_rate'                             => 'float',
        'locked_discount'                         => 'float',
        'can_submit_app_own'                      => 'integer',
        'can_submit_app_others'                   => 'integer',
        'can_select_app_owner_own'                => 'integer',
        'can_select_app_owner_others'             => 'integer',
        'attach_to_users_on_applications_created' => 'integer',
        'attach_to_users_on_applications_updated' => 'integer',
        'can_select_application'                  => 'integer',
        'can_select_quote'                        => 'integer',
        'can_select_tnf'                          => 'integer',
        'can_select_scenario'                     => 'integer',
        'can_select_app_consumer_asset'           => 'integer',
        'can_select_app_consumer_personal'        => 'integer',
        'can_select_app_commercial_asset'         => 'integer',
        'can_select_app_commercial_funding'       => 'integer',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'bid' => 0,
        'b2b' => 0,
        'assister' => 0,
    ];

    public static $excludeFromSchemaAttributes = [
        'settingable_type',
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
            'owner' => null,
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
        $accessibleUsers = Resources::getClass('users')::allAccessible($user);
        $accessibleUsers = $accessibleUsers->pluck('id')->toArray();

        $userSettings = self::where('settingable_type', 'users');
        $records = collect($userSettings->where(function ($query) use ($accessibleUsers) {
            $query->whereIn('settingable_id', $accessibleUsers);
        })->get());

        return $records;
    }
}
