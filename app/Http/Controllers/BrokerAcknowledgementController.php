<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Application\BrokerAcknowledgement;
use Illuminate\Support\Arr;
use Inertia\Inertia;
use Vinkla\Hashids\Facades\Hashids;

class BrokerAcknowledgementController
{
    public function __invoke(string $hashId)
    {
        $id = Arr::first(Hashids::decode($hashId));
        $brokerAcknowledgement = BrokerAcknowledgement::whereKey($id)->first();

        if ($brokerAcknowledgement && ! $brokerAcknowledgement->isSigned() && $brokerAcknowledgement->url) {
            return redirect()->away($brokerAcknowledgement->url);
        }

        return Inertia::render('BrokerAcknowledgement', [
            'notFound' => is_null($brokerAcknowledgement),
            'signed' => $brokerAcknowledgement?->isSigned(),
        ]);
    }
}
