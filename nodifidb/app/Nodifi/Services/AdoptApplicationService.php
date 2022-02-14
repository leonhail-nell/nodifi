<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\JsonApi\V1\Applications\Authorizer;
use App\Models\Application\Application;
use App\Nodifi\Service;
use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class AdoptApplicationService extends Service
{
    use ValidatesRequests;

    protected $name = 'adopt';

    protected Application $application;

    protected function runService(): void
    {
        $this->validate(static::$request, [
            'data.application-id' => [
                'required',
                Rule::exists(Resources::getClass('applications'), 'guid')->where(function (Builder $query) {
                    $query->whereNull('owner_user_id');
                }),
            ],
            'data.user-id' => [
                'required',
                Rule::exists(Resources::getClass('users'), 'id'),
            ],
        ]);

        $this->ensureActorCanAccessAdoptee();
        $this->ensureApplicationIsAccessibleToUsers();

        $this->application->owner()->associate(static::$request->user())->save();

        $this->responseStatus = Response::HTTP_OK;
        $this->responseData = [
            'message' => 'Application adopted successfully.',
            'data' => [
                'user-id' => static::$request->user()->id,
                'application-id' => $this->application->id,
                'application-guid' => $this->application->guid,
            ],
        ];
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureActorCanAccessAdoptee(): void
    {
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureApplicationIsAccessibleToUsers(): void
    {
        /** @var \App\User $adoptee */
        $adoptee = Resources::getModel('users')->firstWhere('id', $this->data('data.user-id'));

        $this->application = Resources::getModel('applications')->firstWhere('guid', $this->data('data.application-id'));

        if (static::$request->user()->isB2b()) {
            // check request user has access to application
            (new Authorizer)->authorizeForUser(static::$request->user(), 'update', $this->application);

            // check adopting user has access to application
            (new Authorizer)->authorizeForUser($adoptee, 'read', $this->application);
        }
    }
}
