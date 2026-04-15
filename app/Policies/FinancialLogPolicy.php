<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Application\FinancialLog;

/**
 * @extends FamResourcePolicy<FinancialLog>
 */
final class FinancialLogPolicy extends FamResourcePolicy {}
