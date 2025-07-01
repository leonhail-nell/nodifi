<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\CreateApplicationTemplate;
use App\Data\Applications\ApplicationData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Pages\Applications\CreateApplicationTemplateRequest;
use App\Models\Application\Application;
use App\Models\Application\Group;
use App\User;

class CreateApplicationTemplateController extends Controller
{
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
