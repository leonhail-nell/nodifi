<?php

declare(strict_types=1);

namespace App\Crm\Todos\Http\Controllers;

use App\Crm\Todos\Data\Responses\TodoData;
use App\Crm\Todos\Http\Requests\CreateTodoRequest;
use App\Models\Application\Application;

final class CreateTodoController
{
    public function __invoke(
        Application $application,
        CreateTodoRequest $request,
    ): TodoData {
        return TodoData::fromTodo(
            $application->todos()->create([
                'text' => $request->input('text'),
                'completed' => false,
                'created_by' => $request->authenticatedUser()->id,
            ])
        );
    }
}
