<?php

namespace App\Events\FileNote;

use App\Models\Application\Application;
use App\Models\Application\AssisterSubmission;
use App\Models\Application\FileNote;
use App\User;
use Illuminate\Support\Facades\Auth;

class Created
{
    public ?Application $application;

    public ?AssisterSubmission $assisterSub;

    public ?User $authUser;

    public ?FileNote $fileNote;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(?FileNote $fileNote, ?Application $application, ?AssisterSubmission $assisterSub)
    {
        $this->fileNote = $fileNote;
        $this->application = $application;
        $this->authUser = Auth::user();
        $this->assisterSub = $assisterSub;
    }
}
