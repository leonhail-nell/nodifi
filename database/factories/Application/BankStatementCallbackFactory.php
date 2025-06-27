<?php

namespace Database\Factories\Application;

use Illuminate\Database\Eloquent\Factories\Factory;
use Tests\Concerns\HasPayloads;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\BankStatementCallback>
 */
class BankStatementCallbackFactory extends Factory
{
    use HasPayloads;

    public function definition(): array
    {
        return [
            //
        ];
    }

    public function withRawData(string $fixture = ''): self
    {
        return $this->state([
            'referral_code' => 'LMAA',
            'raw_data' => $this->fixture($fixture ?: 'bank-statements/lmaa-lee-testing-bank-of-statements', false),
        ]);
    }

    public function withRawCentrelinkData(): self
    {
        return $this->withRawData('bank-statements/centrelink');
    }
}
