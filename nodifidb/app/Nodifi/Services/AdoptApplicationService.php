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

    protected function runService()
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

        $this->ensureUserCanAccessApplication();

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

    private function ensureUserCanAccessApplication()
    {
        (new Authorizer)->update(
            $this->application = Resources::getModel('applications')->firstWhere('guid', $this->data('data.application-id')),
            static::$request
        );

        //(new Authorizer)->read($this->application, static::$request);
    }
}
