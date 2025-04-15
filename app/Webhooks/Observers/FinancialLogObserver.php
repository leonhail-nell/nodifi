<?php

declare(strict_types=1);

namespace App\Webhooks\Observers;

use App\Models\Application\FinancialLog;
use App\Webhooks\Enums\ReferralType;
use App\Webhooks\Jobs\DispatchFinancialLogWebhook;
use Illuminate\Container\Attributes\Config;

final readonly class FinancialLogObserver
{
    public function __construct(
        #[Config('webhook.observers.financial_log.delay')] private int $delay,
    ) {}

    public function created(FinancialLog $financialLog): void
    {
        DispatchFinancialLogWebhook::dispatch($financialLog, ReferralType::Created)->delay($this->delay);
    }

    public function updated(FinancialLog $financialLog): void
    {
        DispatchFinancialLogWebhook::dispatch($financialLog, ReferralType::Updated)->delay($this->delay);
    }
}
