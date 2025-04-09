<?php

declare(strict_types=1);

namespace App\Webhooks\Observers;

use App\Models\Model;

/**
 * @template T of \App\Models\Model
 */
abstract class ConditionalWebhookObserver
{
    /**
     * @param  T  $model
     */
    abstract protected function shouldDispatch(Model $model): bool;
}
