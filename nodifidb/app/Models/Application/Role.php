<?php

namespace App\Models\Application;

use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    protected $table = 'approles';

    public function getRelated()
    {
        return [
        ];
    }
}
