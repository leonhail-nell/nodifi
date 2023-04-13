<?php

namespace App\Events\Group;

use App\Events\CRUD;

class Updated extends CRUD
{
    protected $type = 'updated';
}
