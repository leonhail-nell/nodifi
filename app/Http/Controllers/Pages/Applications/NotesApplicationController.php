<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Data\Applications\ApplicationData;
use App\Data\Applications\PersonData;
use App\Enums\NotificationType;
use App\Http\Controllers\Controller;
use App\Models\Application\Application;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class NotesApplicationController extends Controller
{
    public function index(Application $application)
    {
        $application->load([
            'people.kind',
        ]);

        $people = $application->people->filter(fn ($person) => ! $person->isOrphan())->values();

        return Inertia::render('Applications/NotesPage', [
            'application' => collect(ApplicationData::from($application))
                ->put('people', PersonData::collection($people)),
        ]);
    }

    public function update(Request $request, Application $application)
    {
        $this->authorize('update', $application);

        throw_unless($request->has('notes'), ValidationException::withMessages(['notes' => 'Notes are required.']));

        $application->update([
            'notes' => $request->input('notes'),
        ]);

        return back()->withNotification(
            NotificationType::Success,
            'Notes Updated',
            'The application notes have been updated.'
        );
    }
}
