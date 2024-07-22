<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\CreateApplicationTemplate;
use App\Data\Applications\ApplicationData;
use App\Enums\ApiGroup;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\OpenApi\Attributes\Operation;
use App\OpenApi\Attributes\Request;
use App\OpenApi\Attributes\Response;
use App\OpenApi\Attributes\Tag;
use App\User;

class CreateApplicationController extends Controller
{
    #[Operation('Create Application')]
    #[Tag(ApiGroup::ApplicationFormsApplications->value)]
    #[Request(CreateApplicationTemplateRequest::class)]
    #[Response(ApplicationData::class)]
    public function __invoke(
        CreateApplicationTemplateRequest $request,
        CreateApplicationTemplate $createApplication,
    ) {
        $this->authorize('create', [
            Application::class,
            User::findOrFail($request->integer('owner_user_id')),
            Group::findOrFail($request->integer('group_id')),
        ]);

        return ApplicationData::from($createApplication($request));
    }
}
