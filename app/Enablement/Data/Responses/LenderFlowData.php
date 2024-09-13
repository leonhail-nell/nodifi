<?php

declare(strict_types=1);

namespace App\Enablement\Data\Responses;

use App\Data\Data;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
final class LenderFlowData extends Data
{
    public function __construct(
        public string $flow = '',
        public string $message = '',
    ) {}

    public static function fromLenderFlowServiceResponse(array $lenderFlowServiceResponse): self
    {
        return new self(
            flow: $lenderFlowServiceResponse['flow'] ?? '',
            message: $lenderFlowServiceResponse['message'] ?? '',
        );
    }
}
