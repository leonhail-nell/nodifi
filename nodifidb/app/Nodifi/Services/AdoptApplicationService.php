<?php

namespace App\Nodifi\Services;

use App\Events\Application\Adopted;
use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Application;
use App\Nodifi\Service;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AdoptApplicationService extends Service
{
    protected $name = 'adopt';

    protected User $adoptee;

    protected Application $application;

    protected $dispatchEvent = true;

    /**
     * @throws \Illuminate\Validation\ValidationException|\Symfony\Component\HttpKernel\Exception\HttpException
     */
    protected function runService(): void
    {
        $this
            ->ensureB2cUser()
            ->ensureValidPayload()
            ->ensureApplicationIsOwnerless()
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
                'uuid',
                Rule::exists(Resources::getClass('applications'), 'guid'),
            ],
        ])->validate();

        return $this;
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureApplicationIsOwnerless(): self
    {
        $application = Resources::getClass('applications')::where('guid', $this->data('data.application-guid'))->whereNull('owner_user_id')->first();

        abort_if(is_null($application), 422, 'Cannot adopt. Application already has an owner.');

        $this->application = $application;

        return $this;
    }

    /**
     * @throws \Symfony\Component\HttpKernel\Exception\HttpException
     */
    private function ensureB2cUser(): self
    {
        abort_unless(static::$request->user(), 403, 'Guest users cannot adopt applications.');

        // Only B2C users may adopt applications
        abort_if(static::$request->user()->isB2b(), 403, 'B2B users cannot adopt applications.');

        return $this;
    }

    private function adoptApplication(): self
    {
        $this->application->owner()->associate(static::$request->user())->save();

        Event::dispatch(new Adopted(static::$request->user(), $this->application));

        return $this;
    }

    private function setResponse(): void
    {
        $this->responseStatus = Response::HTTP_OK;

        $this->responseData = [
            'message' => 'Application adopted successfully.',
            'data' => [
                'user-id' => static::$request->user()->getKey(),
                'application-id' => $this->application->id,
                'application-guid' => $this->application->guid,
            ],
        ];
    }
}
