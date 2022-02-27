<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Service;
use App\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdoptApplicationService extends Service
{
    protected $name = 'adopt';

    protected User $adoptee;

    protected Application $application;

    /**
     * @throws \Illuminate\Validation\ValidationException|\Symfony\Component\HttpKernel\Exception\HttpException
     */
    protected function runService(): void
    {
        $this
            ->ensureB2CUserAdoption()
            ->ensureValidPayload()
            ->ensureApplicationIsAccessibleToAdoptee()
            ->adoptApplication()
            ->setResponse();
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureValidPayload(): self
    {
        Validator::make($this->data('data'), [
            'application-guid' => [
                'required',
                Rule::exists(Resources::getClass('applications'), 'guid')->where(function (Builder $query) {
                    $query->whereNull('owner_user_id');
                }),
            ],
            'user-id' => [
                'required',
                Rule::exists(Resources::getClass('users'), 'id'),
            ],
        ])->validate();

        return $this;
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureApplicationIsAccessibleToAdoptee(): self
    {
        /* @var \App\User $adoptee */
        $this->adoptee = Resources::getModel('users')->firstWhere('id', $this->data('data.user-id'));

        $this->application = Resources::getModel('applications')
            ->with('group')
            ->firstWhere('guid', $this->data('data.application-guid'));

        // Check adopting user has access to application
        abort_unless($this->application->accessible('update', $this->adoptee), 403,
            "Adopting user does not have access to the application's group."
        );

        return $this;
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureB2CUserAdoption(): self
    {
        abort_unless(static::$request->user(), 403, 'Guest users cannot adopt applications.');

        // NOTE: At the moment we simply deny B2B user access to this service due to complications
        // with resolving authorisation logic for user and application access for the auth user.
        abort_if(static::$request->user()->isB2b(), 403, 'B2B users cannot adopt applications.');

        return $this;
    }

    private function adoptApplication(): self
    {
        $this->application->owner()->associate($this->adoptee)->save();

        return $this;
    }

    private function setResponse(): void
    {
        $this->responseStatus = Response::HTTP_OK;

        $this->responseData = [
            'message' => 'Application adopted successfully.',
            'data' => [
                'user-id' => $this->adoptee->id,
                'application-id' => $this->application->id,
                'application-guid' => $this->application->guid,
            ],
        ];
    }
}
