<?php

declare(strict_types=1);

namespace App\Enablement\Http\Controllers;

use App\Models\Application\Application;
use App\User;
use Illuminate\Http\Request;

final readonly class CreateSubmissionAcknowledgementsController
{
    public function __invoke(
        Request $request,
        Application $application,
    ) {
        /** @var User $user */
        $user = $request->user();
        $terms = $request->collect()->values();

        $existingTerms = $application->commitments()
            ->where('committer_user_id', $user->id)->get()
            ->flatMap(fn ($commitment) => $commitment->terms()->pluck('id'));

        if ($existingTerms->isEmpty()) {
            $application->commitments()->create([
                'committer_user_id' => $user->id,
                'application_id' => $application->id,
            ])->terms()->sync($terms);
        }

        return response()->noContent();
    }
}
