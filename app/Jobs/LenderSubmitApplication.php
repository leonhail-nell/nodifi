<?php

namespace App\Jobs;

use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;

class LenderSubmitApplication implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    public function __construct(
        public Application $application,
        public string $lenderClass,
        public ?User $authenticatedUser,
        public ?LenderSubmission $lenderSubmission,
    ) {
    }

    public function handle(): void
    {
        App::make($this->lenderClass, [
            'application' => $this->application,
            'authenticatedUser' => $this->authenticatedUser,
            'lenderSubmission' => $this->lenderSubmission,
        ])->run();
    }
}
