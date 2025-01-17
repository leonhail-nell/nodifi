<?php

declare(strict_types=1);

namespace App\Nodifi\Support\RestructureApplication;

use App\Models\Application\Application;

final readonly class RestructureApplication
{
    private function __construct(
        private Application $application,
    ) {}

    public static function make(Application $application): self
    {
        return new self($application);
    }

    public function individual(): RestructureToIndividualApplication
    {
        return RestructureToIndividualApplication::make($this->application);
    }

    public function business(): RestructureToBusinessApplication
    {
        return RestructureToBusinessApplication::make($this->application);
    }

    public function commercial(): RestructureToCommercialApplication
    {
        return RestructureToCommercialApplication::make($this->application);
    }
}
