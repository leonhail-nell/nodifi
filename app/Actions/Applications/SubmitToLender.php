<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Actions\Action;
use App\Lender\Submit;
use App\Models\Application\Application;
use App\Models\Application\LenderSubmission;
use App\Nodifi\Enum\Values\ApplicationStage;
use App\Nodifi\Enum\Values\ApplicationStatus;
use App\Nodifi\Enum\Values\ApplicationTarget;
use App\User;
use Illuminate\Support\Facades\Gate;

final class SubmitToLender extends Action
{
    public function __invoke(Application $application, User $user): Application
    {
        Gate::forUser($user)->authorize('update', $application);

        // Reload the application with the eager-loads required by the lender submission pipeline.
        /** @var Application $application */
        $application = Application::with([
            'assisterSubmissions',
            'leads',
            'loan' => fn ($query) => $query->with([
                'selectedLenderQuoteAlgorithm.lenderSubmissionConnectorType',
                'selectedLenderQuoteAlgorithm.lender',
                'actualLenderQuoteAlgorithm.lenderSubmissionConnectorType',
                'actualLenderQuoteAlgorithm.lender',
            ]),
            'owner.ownedConnectors.type',
        ])->where('guid', $application->guid)->firstOrFail();

        // Deactivate any active lender submissions.
        $application->lenderSubmissions()->active()->update([
            'active' => 0,
        ]);

        // Resolve the target — default to lender when not explicitly set to assister.
        $application->forceFill([
            'target' => ($application->target?->equals(ApplicationTarget::assister()) ?: false)
                ? $application->target
                : ApplicationTarget::lender(),
        ])->save();

        if ($application->target?->equals(ApplicationTarget::lender()) ?: false) {
            $application->update([
                'status' => ApplicationStatus::review(),
                'stage' => ApplicationStage::submittingToTarget(),
            ]);
        }

        $lenderSubmission = $application->lenderSubmissions()->save(
            LenderSubmission::make()->forceFill([
                'lender_id' => $application->loan->actualLender->id,
                'active' => 1,
                'submitted_by' => $user->id,
            ])
        );

        abort_if(
            $lenderSubmission === false,
            400,
            'Failed to create lender submission record for Application '.$application->id
        );

        Submit::loan($application)
            ->withLenderSubmission($lenderSubmission)
            ->forUser($user)
            ->now();

        return $application->fresh();
    }
}
