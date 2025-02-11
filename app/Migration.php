<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Migration extends Model
{
    /**
     * Do not automatically manage timestamps by Eloquent.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'migrations';

    /**
     * @var array<string, string>
     */
    protected $casts = [
        'id' => 'integer',
        'migration' => 'string',
        'batch' => 'integer',
    ];
}
