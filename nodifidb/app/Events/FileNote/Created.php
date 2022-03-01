<?php

namespace App\Events\FileNote;

use Illuminate\Support\Facades\Auth;

class Created
{
    public $fileNote;
    public $authuser;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct($fileNote)
    {
        $this->fileNote = $fileNote;
        $this->authUser = Auth::user();
    }
}
