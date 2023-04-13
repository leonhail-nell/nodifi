<?php

namespace App\Events;

class CRUD
{
    public $record;

    public $eventName;

    public $data;

    /**
     * String - created, read, updated, deleted.
     */
    protected $type = '';

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($record, $data = null)
    {
        $this->record = $record;
        $this->eventName = $record::EVENTS[$this->type] ?? 'Unknown CRUD Event';
        $this->data = $data;
    }
}
