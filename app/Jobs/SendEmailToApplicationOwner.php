<?php

namespace App\Jobs;

use App\Http\Controllers\EmailController;
use App\Jobs\Concerns\TagsJobs;
use App\Models\Application\Application;
use App\Models\Flex\Flow;
use App\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SendEmailToApplicationOwner implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels, TagsJobs;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(
        public Application $application,
        public Flow $flow,
        public ?User $user = null,
    ) {
        if (is_null($user)) {
            $this->user = Auth::user();
        }
    }

    public function handle(): void
    {
        if (! $this->flow->hasInviteTag()) {
            return;
        }

        if (! Arr::exists($this->application->getActiveAssisterSubmission()?->external_data ?? [], 'sf-opportunity')) {

            Log::info('Lead is not yet converted to Opportunity', [
                'application' => $this->application->guid,
                'flow' => $this->flow->slug,
            ]);

            return;
        }

        $this->application->load('people');

        App::make(EmailController::class, [
            'data' => (object) [
                'to' => $this->application->ownerNotificationEmail(),
                'subject' => 'Application Form Completed',
                'body' => [
                    'tenant' => getCurrentTenant(),
                    'name' => $this->application->getPrimaryPerson()->name(),
                    'username' => $this->user->username,
                    'email' => $this->user->email,
                    'url' => getNodifiCloudUrl("/{$this->application->group->slug}/applications/invite-completed-landing", ['app' => $this->application->guid]),
                    'owner' => $this->application->owner->name,
                ],
                'template' => 'emails/templates/users/staff/flow-completed-by-applicant',
            ],
        ])->sendMail();
    }
}
