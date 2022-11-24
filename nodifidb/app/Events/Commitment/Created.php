<?php

namespace App\Events\Commitment;

class Created
{
    public $commitment;

    public $eventName;

    public $data;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($commitment, $data = null)
    {
        $this->commitment = $commitment;
        $this->eventName = $commitment::EVENTS['created'];
        $this->data = $data;
    }
}
