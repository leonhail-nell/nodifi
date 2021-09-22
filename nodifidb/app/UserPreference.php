<?php

namespace App;

use App\Models\Application\Group;
use Illuminate\Database\Eloquent\Model;

class UserPreference extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'active_group_id'    => 'integer',
        'user_id'            => 'integer',
    ];

    // default `type`
    const TYPE = 'user-preferences';

    // foreign key name
    protected const FOREIGN_KEY_NAME = 'user_preference_id';

    public function getRelated()
    {
        return [
            'active-group' => 'activeGroup',
            'user'         => null,
        ];
    }

    public function getCasts()
    {
        return $this->casts;
    }

    public static function foreignKeyName()
    {
        return self::FOREIGN_KEY_NAME;
    }

    public function activeGroup()
    {
        return $this->belongsTo(Group::class, 'active_group_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
