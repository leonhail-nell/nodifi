<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages\Applications;

use App\Data\Applications\ApplicationData;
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
        return Inertia::render('Applications/NotesPage', [
            'application' => ApplicationData::from($application),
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
