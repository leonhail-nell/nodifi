<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\LixiTransactionRequest;
use App\Models\Application\Group;
use App\Models\Application\ReferralHub;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\Enum\ReferralType;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\TransformLixi;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class LixiTransactionServiceController
{
    protected Group $group;

    protected LixiPackage $package;

    protected ?ReferralHub $referralHub = null;

    protected ?Form $referralType;

    public function __invoke(LixiTransactionRequest $request): JsonResponse
    {
        $this->prepareForProcessing($request);

        $application = DB::transaction(fn () => TransformLixi::make(
            package: $this->package,
            referralHub: $this->referralHub,
            referralType: $this->referralType ?? Form::myCrmTickFlick(),
            groupId: (int) $this->group->id,
        )->toNodifi());

        // Store the *encrypted* package on disk for later review.
        Storage::put(
            "lixi-request-{$request->requestId()}",
            Crypt::encryptString($request->getContent())
        );

        return response()->json([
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
        ], Response::HTTP_CREATED);
    }

    protected function prepareForProcessing(LixiTransactionRequest $request): void
    {
        $this->package = new LixiPackage($request->json('lixi'));
        $this->group = Group::findOrFail($request->string('groups.id')->value());

        if ($request->has('referralTypeId')) {
            $this->referralType = $request->enum('referralTypeId', ReferralType::class)?->toForm();
        }

        if (filled($request->json('referralHubId'))) {
            $this->referralHub = ReferralHub::findOrFail($request->string('referralHubId')->value());
        }
    }
}
