<?php

declare(strict_types=1);

namespace App\Crm\Todos\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Application\Todo;
use Illuminate\Http\Response;

final class DeleteTodoController
{
    public function __invoke(
        Application $application,
        Todo $todo,
    ): Response {
        $todo->delete();

        return response()->noContent();
    }
}
