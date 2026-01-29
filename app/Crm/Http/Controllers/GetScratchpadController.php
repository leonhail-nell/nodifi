<?php

declare(strict_types=1);

namespace App\Crm\Http\Controllers;

use App\Data\Shared\Responses\ScratchpadData;
use App\Models\Application\Application;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

final readonly class GetScratchpadController
{
    public function __invoke(Request $request, Application|Collection|Individual|Organisation $entity)
    {
        $scratchpad = $entity->getOrCreateScratchpad($request->authenticatedUser());

        return response()->json(
            ScratchpadData::fromNote($scratchpad),
            $scratchpad->wasRecentlyCreated ? Response::HTTP_CREATED : Response::HTTP_OK
        );
    }
}
