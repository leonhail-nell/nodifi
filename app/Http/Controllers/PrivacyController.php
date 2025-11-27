<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Application\Person;
use App\Models\Application\PrivacyDisclosure;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Vinkla\Hashids\Facades\Hashids;

final readonly class PrivacyController
{
    public function __invoke(
        string $hashId,
    ) {
        $id = Arr::first(Hashids::decode($hashId));

        abort_if(
            is_null($privacyDisclosure = PrivacyDisclosure::whereKey($id)->first() ?: Person::whereKey($id)->first()?->privacyDisclosure),
            Response::HTTP_NOT_FOUND,
        );

        if (! $privacyDisclosure->isSigned() && filled($privacyDisclosure->url)) {
            return redirect()->away($privacyDisclosure->url);
        }

        return redirect()->to('client-document-signed');
    }
}
