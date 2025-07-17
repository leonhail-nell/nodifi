<?php

namespace Database\Factories\Application;

use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\DocumentCollectionFile>
 */
class DocumentCollectionFileFactory extends Factory
{
    public function definition(): array
    {
        return [
            'document_collection_request_id' => DocumentCollectionRequest::factory()
                ->create()
                ->id,
            'type' => $this->faker->randomElement(DocumentType::cases()),
            'custom_name' => $this->faker->name(),
            'person_id' => null,
            'business_id' => null,
        ];
    }

    public function withPerson(?Person $person = null): self
    {
        return $this->afterCreating(
            fn ($model) => $model
                ->person()
                ->associate($person ?: Person::factory()->create())
                ->save()
        );
    }

    public function withBusiness(?Business $business = null): self
    {
        return $this->afterCreating(
            fn ($model) => $model
                ->business()
                ->associate($business ?: Business::factory()->create())
                ->save()
        );
    }

    public function withUploadedFile(string $name = ''): self
    {
        return $this->afterCreating(
            fn ($model) => $model->storeFile(UploadedFile::fake()->create($name ?: 'test.txt', 1024))
        );
    }
}
