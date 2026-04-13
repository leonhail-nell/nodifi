<?php

namespace App\Models\Application;

use App\Models\Model;
use App\Observers\UserSettingObserver;
use App\User;
use App\Values\AustralianPhoneNumber;
use Glhd\Bits\Database\HasSnowflakes;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Collection;

/**
 * @property-read int $api_rate_limit
 */
#[ObservedBy(UserSettingObserver::class)]
class UserSetting extends Model
{
    use HasFactory;
    use HasSnowflakes;

    // default `type`
    const TYPE = 'user-settings';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'user_setting_id';

    public $type = self::TYPE;

    public static $excludeFromSchemaAttributes = [
        'settingable_type',
        'api_rate_limit',
        'introducer_email',
        'introducer_phone',
    ];

    /** @var list<string> */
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
        'can_select_app_inspector',
        'can_select_integrations',
        'can_select_credit_papers',
        'can_use_application_forms',
        'can_execute_referral_hub_agreement',
        'can_use_document_data_via_mycrm',
        'asset_broker',
        'restrict_to_lightning_lenders',
        'introducer',
        'introducer_support',
        'api_rate_limit',
        'introducer_email',
        'introducer_phone',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'bid' => 0,
        'b2b' => 0,
        'assister' => 0,
    ];

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public static function allAccessible($user): Collection
    {
        $accessibleUsers = User::allAccessible($user);
        $accessibleUsers = $accessibleUsers->pluck('id')->toArray();

        $userSettings = self::where('settingable_type', 'users');
        $records = collect($userSettings->where(function ($query) use ($accessibleUsers) {
            $query->whereIn('settingable_id', $accessibleUsers);
        })->get());

        return $records;
    }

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

    /**
     * @return MorphTo<User, $this>
     */
    public function owner(): MorphTo
    {
        return $this->morphTo('settingable');
    }

    public function canSelectForOther(): bool
    {
        return $this->can_select_app_owner_others === 1;
    }

    /**
     * @return Attribute<int, never>
     */
    public function apiRateLimit(): Attribute
    {
        return Attribute::get(
            fn (?int $apiRateLimit) => $apiRateLimit ?: config('app.requests_per_minute'),
        );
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
            'settingable_id' => 'string',
            'settingable_type' => 'string',
            'bid' => 'integer',
            'b2b' => 'integer',
            'assister' => 'integer',
            'locked_rate' => 'float',
            'locked_discount' => 'float',
            'can_submit_app_own' => 'integer',
            'can_submit_app_others' => 'integer',
            'can_select_app_owner_own' => 'integer',
            'can_select_app_owner_others' => 'integer',
            'attach_to_users_on_applications_created' => 'integer',
            'attach_to_users_on_applications_updated' => 'integer',
            'can_select_application' => 'integer',
            'can_select_quote' => 'integer',
            'can_select_tnf' => 'integer',
            'can_select_scenario' => 'integer',
            'can_select_app_consumer_asset' => 'integer',
            'can_select_app_consumer_personal' => 'integer',
            'can_select_app_commercial_asset' => 'integer',
            'can_select_app_commercial_funding' => 'integer',
            'can_select_app_inspector' => 'integer',
            'can_select_integrations' => 'integer',
            'can_select_credit_papers' => 'integer',
            'can_use_application_forms' => 'boolean',
            'can_execute_referral_hub_agreement' => 'boolean',
            'can_impersonate_users' => 'boolean',
            'asset_broker' => 'integer',
            'restrict_to_lightning_lenders' => 'array',
            'api_rate_limit' => 'integer',
            'introducer_email' => 'string',
            'introducer_phone' => AustralianPhoneNumber::class,
        ];
    }
}
