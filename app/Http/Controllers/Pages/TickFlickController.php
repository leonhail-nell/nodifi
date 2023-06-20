<?php

declare(strict_types=1);

namespace App\Http\Controllers\Pages;

use App\Actions\TickFlick\CreateTickFlick;
use App\Actions\Users\GetAccessibleUsers;
use App\Http\Requests\Pages\CreateTickFlickRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class TickFlickController
{
    public function index(GetAccessibleUsers $getAccessibleUsers)
    {
        return Inertia::render('TickFlickPage', [
            'users' => $getAccessibleUsers(Auth::user()),
            'success' => Session::get('success') ?? false,
        ]);
    }

    public function store(CreateTickFlickRequest $request, CreateTickFlick $createTickFlick): RedirectResponse
    {
        $createTickFlick($request);

        return to_route('inertia.tickflick.index')->with('success', true);
    }
}
