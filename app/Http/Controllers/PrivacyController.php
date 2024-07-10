<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Vinkla\Hashids\Facades\Hashids;

class PrivacyController
{
    public function __invoke(string $hashId)
    {
        $id = Arr::first(Hashids::decode($hashId));
        $privacyDisclosure = PrivacyDisclosure::find($id) ?? Person::find($id)?->privacyDisclosure;

        if ($privacyDisclosure && ! $privacyDisclosure->isSigned() && $privacyDisclosure->url) {
            return redirect()->away($privacyDisclosure->url);
        }

        return Inertia::render('Pages/Privacy', [
            'notFound' => is_null($privacyDisclosure),
            'signed' => $privacyDisclosure?->isSigned(),
        ]);
    }
}
