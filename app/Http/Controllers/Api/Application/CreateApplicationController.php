<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Application;

use App\Actions\Applications\CreateApplication;
use App\Data\Applications\ApplicationData;
use App\Enums\Applications\ApplicationFormType;
use App\Enums\Applications\ProductType;
use App\Exceptions\UserException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Applications\CreateApplicationRequest;
use App\Models\Application\Application;
use App\User;
use Illuminate\Support\Facades\Gate;

final class CreateApplicationController extends Controller
{
    public function __invoke(
        CreateApplicationRequest $request,
        CreateApplication $createApplication,
    ) {
        Gate::forUser($request->authenticatedUser())
            ->authorize('create', [
                Application::class,
                $user = User::whereKey($request->input('assignTo'))->firstOrFail(),
                $user->defaultGroup,
            ]);

        throw_unless(
            filled($user->defaultGroup),
            UserException::hasNoDefaultGroup(
                user: $user,
            )
        );

        return ApplicationData::fromApplication(
            $createApplication->__invoke(
                applicationType: $request->enum('applicationType', ApplicationFormType::class) ?? ApplicationFormType::Individual,
                group: $user->defaultGroup,
                user: $user,
                productType: $request->enum('productType', ProductType::class)
            )
        );
    }
}
