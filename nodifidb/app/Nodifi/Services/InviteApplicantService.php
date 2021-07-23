<?php

namespace App\Nodifi\Services;

use App\Events\Application\Invited;
use App\Http\Helpers\DataHelpers;
use App\Http\Helpers\JsonApi\Resources;
use App\Nodifi\Service;

// applications. query service
class InviteApplicantService extends Service
{
    const REQUIRED_DATA = ['application', 'email'];

    protected $name = 'invite';

    protected function runService()
    {
        list($application, $email, $urlRedirect, $firstName, $lastName) = $this->parseData($this->data());

        $application = Resources::getClass('applications')::find($application);

        if ( !$application->accessible('update') ) {
            $this->responseStatus = 403;
            $this->responseData = [
                'message' => "Forbidden Access. You cannot invite user to this application. You do not own nor have access to this application."
            ];

            return;
        }

        $user = $this->getUser($email, $firstName, $lastName, $application->creator->organisation);

        if ($application->users()->find($user)) {
            abort(400, "Cannot invite user [$email] to Application [$application->id]. Already a user of the app.");
        }

        $application->users()->save($user);

        event(new Invited($user, $application, $urlRedirect));

        $this->responseData = [
            'message' => "Successfully invited user to application.",
            'data' => [
                'user' => $user->id,
                'email' => $user->email,
                'application' => $application->id,
            ],
        ];
    }

    private function parseData($data) {

        $data = $data['data'];

        $this->validateData($data);

        return [
            $data['application'],
            $data['email'],
            $data['redirect-url'] ?? null,
            $data['first-name']   ?? null,
            $data['last-name']    ?? null,
        ];
    }

    private function validateData($data) {

        foreach(self::REQUIRED_DATA as $requiredKey) {

            if ( !array_key_exists($requiredKey, $data) ) {
                abort(400, "Application Invite Failed. Missing Required Data: $requiredKey");
            }
        }
    }

    private function getUser($email, $firstName, $lastName, $organistion) {

        $user = Resources::getClass('users')::where('email', $email)->where('active', 1);

        if ( $user->exists() ) {
            $user = $user->first();
        }
        else {

            $user = Resources::getClass('users')::create([
                'username' => $this->createUsername($firstName, $lastName),
                'email' => $email,
                'active' => 1,
            ]);

            $user->organisation()->associate($organistion)->save();
        }

        return $user;
    }

    private function createUsername($firstName, $lastName) {

		$defaultUsername = DataHelpers::readableRandomString(); // default to random string...

        $username = ( $firstName && $lastName ) ? $this->sanitize("$firstName.$lastName") : $defaultUsername;

		// add the auto increment id to ensure uniqueness (the user should be inserted directly after this to ensure the increment doesnt shift).

		$latestId = Resources::getClass('users')::latest()->first()->id + 1;

		return "{$username}.{$latestId}";
    }

    private function sanitize($username) {
        return preg_replace('/[^\da-z.]/i', '', $username);
    }
}