<?php

declare(strict_types=1);

namespace App\ApplicationForms\Data\Models;

use App\Data\Data;
use App\Enablement\Quotes\Http\Requests\SaveCpddPreferenceRequest;
use Spatie\LaravelData\Optional;

class UpdateCreditProposalDisclosureData extends Data
{
    public function __construct(
        public Optional|string|null $lender_name,
        public Optional|bool|null $tmd_client_fit,
        public Optional|string|null $tmd_client_recommendation_reason,
    ) {}

    public static function fromSaveCpddPreferenceRequest(SaveCpddPreferenceRequest $request): static
    {
        return static::defaultOptional([
            'tmd_client_fit' => true,
            'tmd_client_recommendation_reason' => $request->input('recommendationReason'),
        ]);
    }
}
