<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Field extends Model
{
    protected $fillable = [
        'record_type',
        'name',
        'label'
    ];
}
