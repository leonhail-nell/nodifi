<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Integrations;

use App\Enums\RequestHeader;
use App\Http\Requests\Api\Integrations\CreateLixiApplicationRequest;
use App\Nodifi\Enum\Values\Form;
use App\Nodifi\Lixi\LixiPackage;
use App\Nodifi\Lixi\TransformLixi;
use Dedoc\Scramble\Attributes\Group;
use Dedoc\Scramble\Attributes\HeaderParameter;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Throwable;

#[Group('Applications')]
class CreateLixiApplicationController
{
    /**
     * Create an application from a Lixi CAL request.
     */
    #[
        HeaderParameter(
            name: RequestHeader::NodifiGroupId->value,
            description: 'The Nodifi group the application will be assigned to.',
            required: true,
            type: 'integer',
            example: 1032149329925259264
        ),
        HeaderParameter(
            name: RequestHeader::NodifiUserId->value,
            description: 'The Nodifi user the application will be assigned to.',
            required: true,
            type: 'integer',
            example: 1032149333775630336
        ),
        HeaderParameter(
            name: RequestHeader::RequestId->value,
            description: 'String to uniquely identify this request. A UUID (v7) will be generated if not specified.',
            required: false,
            type: 'string',
            example: '0195f519-4dbb-70d7-add7-cf2f5eea604f'
        )
    ]
    public function __invoke(
        CreateLixiApplicationRequest $request,
    ) {
        try {
            $application = DB::transaction(fn () => TransformLixi::make(
                package: LixiPackage::make($request->input('data')),
                referralType: Form::loanOptions(),
                groupId: (int) $request->header(RequestHeader::NodifiGroupId->value),
                ownerId: (int) $request->header(RequestHeader::NodifiUserId->value),
            )->toNodifi());

            return response()->json(
                data: [
                    'message' => 'Application successfully created',
                    'id' => $application->guid,
                ],
                status: Response::HTTP_CREATED
            );
        } catch (Throwable $e) {
            Log::warning("Invalid Lixi integration request. {$e->getMessage()}", [
                'request-id' => $request->header(RequestHeader::RequestId->value),
                'errors' => method_exists($e, 'errors') ? $e->errors() : $e->getMessage(),
            ]);

            throw $e;
        } finally {
            Storage::put(
                "lixi-request-{$request->header(RequestHeader::RequestId->value)}",
                Crypt::encryptString($request->getContent())
            );
        }
    }
}
