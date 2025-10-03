<?php

declare(strict_types=1);

namespace App\Enablement\DirectIntegrations\Contracts;

use App\Enablement\DirectIntegrations\Data\Responses\LenderSpecificFormData;
use App\Enablement\DirectIntegrations\Enums\LenderSpecificForm;
use App\Enablement\DirectIntegrations\Support\SupportedDirectIntegration;
use App\Models\Application\Application;
use App\Nodifi\Support\Specifications\Contracts\Specification;
use Illuminate\Http\Request;

interface LenderSpecifics
{
    public function supports(SupportedDirectIntegration $integration): bool;

    public function form(): LenderSpecificForm;

    public function data(Application $application): LenderSpecificFormData;

    public function rules(): array;

    public function specification(Application $application): ?Specification;

    public function save(Request $request, Application $application): void;
}
