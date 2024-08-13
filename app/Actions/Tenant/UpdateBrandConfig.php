<?php

declare(strict_types=1);

namespace App\Actions\Tenant;

use App\Nodifi\Concerns\Makeable;
use App\Tenant;
use InvalidArgumentException;

class UpdateBrandConfig
{
    use Makeable;

    /**
     * Sets brand config on the tenant.
     *
     * @throws \InvalidArgumentException when invalid colours are supplied.
     */
    public function handle(
        Tenant $tenant,
        string $logo,
        string $primaryColour,
        string $secondaryColour,
        string $tertiaryColour,
    ): void {
        throw_unless(
            $this->validateColours($primaryColour, $secondaryColour, $tertiaryColour),
            new InvalidArgumentException('Primary, secondary, and tertiary colours must be valid hex codes.')
        );

        $tenant->update([
            'theme' => [
                'logo' => $logo,
                'primary_colour' => $primaryColour,
                'secondary_colour' => $secondaryColour,
                'tertiary_colour' => $tertiaryColour,
            ],
        ]);
    }

    private function validateColours(string ...$colours): bool
    {
        return collect($colours)
            ->filter(fn ($colour) => ! $this->validHex($colour))
            ->isEmpty();
    }

    private function validHex(string $code): bool
    {
        return (bool) (preg_match('/^#(\d|[a-f]|[A-F]){6}$/', $code));
    }
}
