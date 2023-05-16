<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;

use App\Lenders\Integrations\MoneyPlace\Actions\ApplicationSubmission;
use App\Lenders\Integrations\MoneyPlace\Requests\SubmitQuoteRequest;

final class SubmitQuoteApplication extends ApplicationSubmission
{
    public function execute(): void
    {
        $this->traveler->sendRequest(
            SubmitQuoteRequest::make($this->traveler->getApplication())
        );
    }
}
