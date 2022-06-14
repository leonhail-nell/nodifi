<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Requests\LixiTransactionRequest;
use App\Models\Application\Group;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\TransformLixi;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class LixiTransactionService extends Service
{
    protected $dispatchEvent = true;

    protected Group $group;

    protected $name = 'lixi-transaction';

    protected LixiPackage $package;

    protected function runService(): void
    {
        $this->ensureValidPayload();

        $application = TransformLixi::make($this->package, static::$request->user())->toNodifi();

        $this->responseStatus = Response::HTTP_CREATED;
        $this->responseData = [
            'message' => 'Application successfully created',
            'application' => [
                'id' => $application->getKey(),
                'guid' => $application->guid,
            ],
            'links' => [
                'self' => getNodifiCloudUrl("/{$this->group->slug}/applications/b2b-landing", [
                    'app' => $application->guid,
                ]),
            ],
        ];
    }

    /**
     * @throws \Illuminate\Validation\ValidationException
     */
    private function ensureValidPayload(): self
    {
        try {
            App::make(LixiTransactionRequest::class);

            $this->package = new LixiPackage(static::$request->json('lixi'));
            $this->group = Resources::getModel('groups')->find(static::$request->json('groups.id'));
        } catch (Throwable $e) {
            Log::warning("Invalid Lixi transaction request. {$e->getMessage()}", [
                'request-id' => $this->requestId(),
                // This could be a ValidationException or it could be some other
                // framework exception, which we should still catch for debug.
                'errors' => method_exists($e, 'errors') ? $e->errors() : $e->getMessage(),
            ]);

            // Store the *encrypted* package on disk for later review.
            Storage::put(
                "lixi-request-{$this->requestId()}",
                Crypt::encryptString(static::$request->getContent())
            );

            // Re-throw so this bubbles up to the HTTP kernel for handling
            throw $e;
        }

        return $this;
    }
}
