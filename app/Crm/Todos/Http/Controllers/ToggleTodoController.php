<?php

declare(strict_types=1);

namespace App\Crm\Todos\Http\Controllers;

use App\Crm\Todos\Data\Responses\TodoData;
use App\Crm\Todos\Http\Requests\UpdateTodoRequest;
use App\Models\Application\Application;
use App\Models\Application\Todo;

final class ToggleTodoController
{
    public function __invoke(
        Application $application,
        Todo $todo,
        UpdateTodoRequest $request,
    ): TodoData {
        $todo->update([
            'completed' => $request->boolean('completed'),
        ]);

        return TodoData::fromTodo($todo->refresh());
    }
}
