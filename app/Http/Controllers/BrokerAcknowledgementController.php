<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Application\BrokerAcknowledgement;
use Illuminate\Support\Arr;
use Vinkla\Hashids\Facades\Hashids;

final readonly class BrokerAcknowledgementController
{
    public function __invoke(
        string $hashId,
    ) {
        $id = Arr::first(Hashids::decode($hashId));

        $brokerAcknowledgement = BrokerAcknowledgement::query()
            ->whereKey($id)
            ->firstOrFail();

        if (! $brokerAcknowledgement->isSigned() && filled($brokerAcknowledgement->url)) {
            return redirect()->away($brokerAcknowledgement->url);
        }

        return redirect()->to('client-document-signed');
    }
}
