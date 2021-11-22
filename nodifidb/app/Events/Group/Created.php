<?php

namespace App\Events\Group;

use App\Events\CRUD;

class Created extends CRUD
{
    protected $type = 'created';
}
