<?php

namespace App\Events\Group;

use App\Events\CRUD;

class Deleted extends CRUD
{
    protected $type = 'deleted';
}
