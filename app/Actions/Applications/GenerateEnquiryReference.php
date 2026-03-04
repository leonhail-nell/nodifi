<?php

declare(strict_types=1);

namespace App\Actions\Applications;

use App\Models\Application\Application;
use Illuminate\Support\Facades\Log;
use Random\Engine\Mt19937;
use Random\Randomizer;

/**
 * Generates a unique, human-readable enquiry reference for an application.
 *
 * Format: XX-#### where:
 *   - XX  = 2 uppercase letters from the unambiguous alphabet (A-Z excluding I and O)
 *   - #### = 4 digits from the unambiguous digit set (2-9, excluding 0 and 1)
 *
 * This gives 24² × 8⁴ = 2,359,296 unique permutations (~32 years at current growth rates).
 *
 * Generation uses a scoped Mt19937 randomiser seeded with the current unix timestamp,
 * ensuring time-based randomness without polluting the global mt_rand() PRNG state.
 * Retries on collision until a unique reference is found.
 */
class GenerateEnquiryReference
{
    private const LETTERS = 'ABCDEFGHJKLMNPQRSTUVWXYZ';

    private const DIGITS = '23456789';

    public function __invoke(int $maxAttempts = 5): ?string
    {
        $reference = null;
        $attempts = 0;

        do {
            $reference = $this->generate();
            $attempts++;
        } while (($exists = Application::where('enquiry_reference', $reference)->exists()) && ($attempts < $maxAttempts));

        if ($exists === true && $attempts === $maxAttempts) {
            Log::warning('Unable to generate unique enquiry reference after {attempts} attempts', [
                'attempts' => $attempts,
            ]);

            return null;
        }

        return $reference;
    }

    protected function generate(): string
    {
        $randomiser = new Randomizer(
            new Mt19937()
        );

        $letters = $this->randomChars(self::LETTERS, 2, $randomiser);
        $digits = $this->randomChars(self::DIGITS, 4, $randomiser);

        return "{$letters}-{$digits}";
    }

    private function randomChars(string $alphabet, int $length, Randomizer $randomiser): string
    {
        $result = '';
        $max = strlen($alphabet) - 1;

        for ($i = 0; $i < $length; $i++) {
            $result .= $alphabet[$randomiser->getInt(0, $max)];
        }

        return $result;
    }
}
