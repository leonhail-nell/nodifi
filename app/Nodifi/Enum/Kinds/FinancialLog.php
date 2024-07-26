<?php

declare(strict_types=1);

namespace App\Nodifi\Enum\Kinds;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self originationFee()
 * @method static self brokerage()
 * @method static self aggregatorCommission()
 * @method static self redraw()
 * @method static self trail()
 * @method static self insurance()
 * @method static self referralFee()
 * @method static self clawback()
 * @method static self lenderRebate()
 * @method static bool isOriginationFee(int|string $value = null)
 * @method static bool isBrokerage(int|string $value = null)
 * @method static bool isAggregatorCommission(int|string $value = null)
 * @method static bool isRedraw(int|string $value = null)
 * @method static bool isTrail(int|string $value = null)
 * @method static bool isInsurance(int|string $value = null)
 * @method static bool isReferralFee(int|string $value = null)
 * @method static bool isClawback(int|string $value = null)
 * @method static bool isLenderRebate(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class FinancialLog extends Kind {}
