<?php

namespace App\Nodifi\Services;

use App\Http\Helpers\JsonApi\Resources;
use App\Http\Requests\LixiTransactionRequest;
use App\Models\Application\Group;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\TransformLixi;
use App\Nodifi\Service;
use App\User;
use Illuminate\Http\Response;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class LixiTransactionService extends Service
{
    protected $dispatchEvent = true;

    protected Group $group;

    protected User $owner;

    protected $name = 'lixi-transaction';

    protected LixiPackage $package;

    protected function runService(): void
    {
        $this->ensureValidPayload();

        $application = TransformLixi::make($this->package, $this->owner)->toNodifi();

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
            $this->owner = Resources::getModel('users')->find(static::$request->json('users.id'));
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
        } finally {
            if (Config::get('debug.lixi.should_email_package_request')
                && ! blank($recipients = Config::get('debug.lixi.email_request_recipient'))
            ) {
                Mail::raw(
                    static::$request->user()->toJson(JSON_PRETTY_PRINT).PHP_EOL.static::$request->getContent(),
                    function (Message $message) use ($recipients) {
                        $message
                            ->from('lixi.package@nodifi.test')
                            ->to($recipients)
                            ->subject('Lixi package for request '.$this->requestId());
                    }
                );
            }
        }

        return $this;
    }
}
