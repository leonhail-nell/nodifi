<?php

namespace App\Events;

class CRUD
{
    /**
     * String - created, read, updated, deleted.
     */
    protected $type = '';

    public $record;
    public $eventName;
    public $data;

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
