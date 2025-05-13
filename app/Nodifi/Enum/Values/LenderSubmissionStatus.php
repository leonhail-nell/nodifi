<?php

namespace App\Nodifi\Enum\Values;

use App\Enablement\Enums\SubmitViaApiStatus;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self lenderSubmissionDispatched()
 * @method static self lenderSubmissionSuccessful()
 * @method static self lenderSubmissionFailed()
 * @method static self lenderSubmissionPending()
 * @method static bool isLenderSubmissionDispatched(int|string $value = null)
 * @method static bool isLenderSubmissionSuccessful(int|string $value = null)
 * @method static bool isLenderSubmissionFailed(int|string $value = null)
 * @method static bool isLenderSubmissionPending(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class LenderSubmissionStatus extends Value
{
    public function toStatusLabel()
    {
        return match ($this) {
            self::lenderSubmissionSuccessful() => SubmitViaApiStatus::Success,
            self::lenderSubmissionFailed() => SubmitViaApiStatus::Failed,
            default => SubmitViaApiStatus::Processing,
        };
    }
}
