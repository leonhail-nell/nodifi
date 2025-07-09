<?php

namespace Database\Factories\Application;

use App\Models\Application\Business;
use App\Models\Application\DocumentCollectionDocument;
use App\Models\Application\DocumentCollectionRequest;
use App\Models\Application\Person;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\DocumentCollectionSubject>
 */
class DocumentCollectionSubjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'document_collection_request_id' => DocumentCollectionRequest::factory()
                ->create()
                ->id,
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

    public function withDocument(?DocumentCollectionDocument $document = null): self
    {
        return $this->afterCreating(
            fn ($model) => $model
                ->documents()
                ->save($document ?: DocumentCollectionDocument::factory()->create())
        );
    }
}
