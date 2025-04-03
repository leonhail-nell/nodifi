<?php

namespace App\Nodifi\Services;

use App\Http\Requests\LixiTransactionRequest;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\Enum\ReferralType;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\TransformLixi;
use App\Nodifi\Service;
use Illuminate\Http\Response;
use Illuminate\Mail\Message;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Throwable;

class LixiTransactionService extends Service
{
    protected $dispatchEvent = true;

    protected Group $group;

    protected $name = 'lixi-transaction';

    protected LixiPackage $package;

    protected ?ReferralHub $referralHub = null;

    protected ?Form $referralType;

    protected function runService(): void
    {
        $this->ensureValidPayload();

        $application = DB::transaction(fn () => TransformLixi::make(
            package: $this->package,
            referralHub: $this->referralHub,
            referralType: $this->referralType ?? Form::myCrmTickFlick(),
            groupId: (int) $this->group->id,
        )->toNodifi());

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
            $this->group = Group::find(static::$request->json('groups.id'));

            if (static::$request->has('referralTypeId')) {
                $this->referralType = static::$request->enum('referralTypeId', ReferralType::class)?->toForm();
            }

            if (filled(static::$request->json('referralHubId'))) {
                $this->referralHub = ReferralHub::find(static::$request->json('referralHubId'));
            }
        } catch (Throwable $e) {
            Log::warning("Invalid Lixi transaction request. {$e->getMessage()}", [
                'request-id' => $this->requestId(),
                // This could be a ValidationException or it could be some other
                // framework exception, which we should still catch for debug.
                'errors' => method_exists($e, 'errors') ? $e->errors() : $e->getMessage(),
            ]);

            // Re-throw so this bubbles up to the HTTP kernel for handling
            throw $e;
        } finally {
            // Store the *encrypted* package on disk for later review.
            Storage::put(
                "lixi-request-{$this->requestId()}",
                Crypt::encryptString(static::$request->getContent())
            );

            if (Config::get('debug.lixi.should_email_package_request')
                && ! blank($recipients = Config::get('debug.lixi.email_request_recipient'))
            ) {
                Mail::raw(
                    static::$request->user()->toJson(JSON_PRETTY_PRINT)."\n".static::$request->getContent(),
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
