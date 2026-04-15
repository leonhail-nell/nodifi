<?php

use App\Lenders\Integrations\FinanceOne\Requests\Consumer\SubmitApplicationRequest;
use App\Models\Application\Application;

/**
 * @param  class-string<SubmitApplicationRequest|App\Lenders\Integrations\FinanceOne\Requests\Commercial\SubmitApplicationRequest>  $request
 */
function financeOneApplicationRequestFromApplication(string $request, Application $application, string $documentId)
{
    $request = new $request(
        submission: $application->lenderSubmission,
        documentId: $documentId,
    );

    $data = Arr::except(
        $request->body()->all(),
        [
            'soleTrader.residential.postal.address',
            'directors.0.residential.postal.address',
            'trustees.0.residential.postal.address',
            'trusteeDirectors.0.residential.postal.address',
            'partners.0.residential.postal.address',
            'partners.1.residential.postal.address',
            'individuals.0.residential.postal.address',
            'individuals.1.residential.postal.address',
            'individuals.0.employment.current.self.0.entity.address',
        ]
    );

    expect($data)->toMatchSnapshot();
}
