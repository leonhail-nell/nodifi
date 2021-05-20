<?php

namespace App\Events\FileNote;

use Illuminate\Support\Facades\Auth;

class Created
{

    public $fileNote, $authuser;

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
