<?php

declare(strict_types=1);

namespace App\Crm\Http\Controllers;

use App\Crm\Http\Requests\UpdateScratchpadRequest;
use App\Data\Shared\Responses\ScratchpadData;
use App\Models\Application\Application;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;

final readonly class UpdateScratchpadController
{
    public function __invoke(
        UpdateScratchpadRequest $request,
        Application|Collection|Individual|Organisation $entity,
    ) {
        ($scratchpad = $entity->getOrCreateScratchpad($user = $request->authenticatedUser()))
            ->forceFill([
                'html_content' => $request->input('content'),
                'updated_by_id' => $user->id,
            ])->save();

        return ScratchpadData::fromNote($scratchpad->refresh());
    }
}
