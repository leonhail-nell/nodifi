<?php

namespace Database\Factories\Application;

use App\Models\Application\Application;
use App\Models\Application\DocumentCollectionFile;
use App\Models\Application\DocumentCollectionSubject;
use App\Models\Application\Person;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Date;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\DocumentCollectionRequest>
 */
class DocumentCollectionRequestFactory extends Factory
{
    public function definition(): array
    {
        return [
            'application_id' => Application::factory()
                ->create()
                ->id,
            'recipient_email' => $this->faker->email(),
            'recipient_phone' => $this->faker->phoneNumber(),
            'recipient_id' => null,
            'revoked_at' => null,
            'via_phone' => $this->faker->boolean(),
            'expires_at' => $this->faker->dateTimeBetween('now', '+1 week'),
        ];
    }

    public function withApplication(?Application $application = null): self
    {
        return $this->afterCreating(
            fn ($model) => $model
                ->application()
                ->associate($application ?: Application::factory()->create())
                ->save()
        );
    }

    public function withRecipient(?Person $person = null): self
    {
        return $this
            ->state([
                'recipient_email' => null,
                'recipient_phone' => null,
            ])
            ->afterCreating(
                fn ($model) => $model
                    ->recipient()
                    ->associate($person ?: Person::factory()->create())
                    ->save()
            );
    }

    public function withCustomEmailRecipient(string $email = ''): self
    {
        return $this->state([
            'via_phone' => false,
            'recipient_email' => $email ?: $this->faker->email(),
            'recipient_phone' => null,
            'recipient_id' => null,
        ]);
    }

    public function withCustomPhoneRecipient(string $phone = ''): self
    {
        return $this->state([
            'via_phone' => true,
            'recipient_email' => null,
            'recipient_phone' => $phone ?: $this->faker->phoneNumber(),
            'recipient_id' => null,
        ]);
    }

    public function withFile(?DocumentCollectionFile $file = null): self
    {
        return $this
            ->afterCreating(
                fn ($model) => $model
                    ->files()
                    ->save($file ?: DocumentCollectionFile::factory()->create())
            );
    }

    public function withSubject(?DocumentCollectionSubject $subject = null)
    {
        return $this->afterCreating(
            fn ($model) => $model
                ->subjects()
                ->save($subject ?: DocumentCollectionSubject::factory()->withPerson()->create())
        );
    }

    public function revoked(): self
    {
        return $this->state([
            'revoked_at' => Date::now(),
        ]);
    }

    public function expired(): self
    {
        return $this->state([
            'expires_at' => Date::now()->subWeeks(2),
        ]);
    }

    public function viaEmail(): self
    {
        return $this->state([
            'via_phone' => false,
        ]);
    }

    public function viaPhone(): self
    {
        return $this->state([
            'via_phone' => true,
        ]);
    }

    public function isEnabledInClientPortal(): self
    {
        return $this->state([
            'is_enabled_in_client_portal' => true,
        ]);
    }
}
