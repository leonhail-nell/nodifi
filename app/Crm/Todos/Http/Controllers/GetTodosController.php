<?php

declare(strict_types=1);

namespace App\Crm\Todos\Http\Controllers;

use App\Crm\Todos\Data\Responses\TodoData;
use App\Models\Application\Application;
use Spatie\LaravelData\DataCollection;

final class GetTodosController
{
    /**
     * @return DataCollection<array-key, TodoData>
     */
    public function __invoke(Application $application): DataCollection
    {
        return TodoData::collect(
            $application->todos()
                ->latest()
                ->get(),
            DataCollection::class
        );
    }
}
