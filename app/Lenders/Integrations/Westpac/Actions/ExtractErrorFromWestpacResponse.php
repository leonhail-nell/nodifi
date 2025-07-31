<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Actions;

use Saloon\XmlWrangler\XmlReader;

class ExtractErrorFromWestpacResponse
{
    public function __invoke(string $responsePayload): ?string
    {
        $faultString = rescue(fn () => XmlReader::fromString($responsePayload)
            ->value('s:Envelope.s:Body.s:Fault.faultstring')
            ->sole()
        );

        return match ($faultString) {
            'Client id or password is invalid.',
            'invalid user name or password' => 'Invalid username or password. Please update your credentials in Integration Settings.',
            default => $faultString,
        };
    }
}
