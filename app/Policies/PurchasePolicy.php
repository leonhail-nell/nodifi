<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\Purchase;

/**
 * @extends FamResourcePolicy<Purchase>
 */
final class PurchasePolicy extends FamResourcePolicy {}
