<?php

namespace App\Nodifi\Enum\Values;

use Spatie\TypeScriptTransformer\Attributes\TypeScript;

/**
 * @method static self lenderSubmissionDispatched()
 * @method static self lenderSubmissionSuccessful()
 * @method static self lenderSubmissionFailed()
 * @method static bool isLenderSubmissionDispatched(int|string $value = null)
 * @method static bool isLenderSubmissionSuccessful(int|string $value = null)
 * @method static bool isLenderSubmissionFailed(int|string $value = null)
 */
#[TypeScript]
class LenderSubmissionStatus extends Value
{
}
