<?php

declare(strict_types=1);

namespace App\Crm\Http\Controllers;

use App\Models\Application\Application;
use App\Models\Crm\Collection;
use App\Models\Crm\Individual;
use App\Models\Crm\Organisation;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

final readonly class ConvertScratchpadToNoteController
{
    public function __invoke(
        Request $request,
        Application|Collection|Individual|Organisation $entity,
    ): Response {
        if ($entity instanceof Collection) {
            throw ValidationException::withMessages([
                'entity' => ['Collections do not support converting scratchpad to notes.'],
            ]);
        }

        $user = $request->authenticatedUser();

        $entity->getOrCreateScratchpad($user)
            ->forceFill([
                'is_scratchpad' => false,
                'subject' => 'Scratchpad',
                'updated_by_id' => $user->id,
            ])->save();

        $entity->scratchpad()
            ->forceCreate([
                'subject' => 'Scratchpad',
                'content' => '',
                'is_scratchpad' => true,
                'created_by_id' => $user->id,
            ]);

        return response()->noContent();
    }
}
