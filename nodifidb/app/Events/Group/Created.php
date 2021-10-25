<?php

namespace App\Events\Group;

class Created
{

    public $group;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($group, $eventName)
    {
        $this->group     = $group;
        $this->eventName = $eventName;
    }
}
