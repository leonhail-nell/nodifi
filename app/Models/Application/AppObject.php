<?php

namespace App\Models\Application;

use App\Models\Model;

class AppObject extends Model
{
    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that should be cast to native types.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'string',
        'name' => 'string',
    ];
}
