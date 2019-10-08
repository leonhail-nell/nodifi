<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Migration extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'migrations';

    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
    'id'=>'integer',
    'migration'=>'string',
    'batch'=>'integer',
  ];
}
