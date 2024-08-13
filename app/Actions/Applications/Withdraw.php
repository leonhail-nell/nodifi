<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Events\FileNote\Created;
use App\Exceptions\ApplicationException;
use App\Models\Application\Application;
use App\Nodifi\Concerns\Makeable;
use App\User;

class Withdraw
{
    use Makeable;

    public function __invoke(Application $application, User $user, string $message): void
    {
        throw_if(
            empty($assisterSubmission = $application->getActiveAssisterSubmission()),
            ApplicationException::noAssisterSubmission($application)
        );

        event(new Created(
            $application->fileNotes()->create([
                'sf_comment_body' => $this->formatMessage($message),
                'sf_creator_name' => $user->username,
            ]),
            $application,
            $assisterSubmission
        ));
    }

    public function formatMessage(string $message): string
    {
        return <<<MESSAGE
A request to withraw this application has been made with the following message:

{$message}
MESSAGE;
    }
}
