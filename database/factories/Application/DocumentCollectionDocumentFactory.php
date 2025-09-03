<?php

namespace Database\Factories\Application;

use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\DocumentCollectionSubject;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Application\DocumentCollectionDocument>
 */
class DocumentCollectionDocumentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'document_collection_subject_id' => DocumentCollectionSubject::factory()
                ->create()
                ->id,
            'type' => $this->faker->randomElement(DocumentType::cases()),
            'name' => $this->faker->text(),
            'description' => $this->faker->text(),
        ];
    }

    public function customDocument(): self
    {
        return $this->state([
            'type' => DocumentType::Custom->value,
            'name' => 'My Custom Document',
            'description' => 'Please upload "My Custom Document" for record-keeping purposes.',
        ]);
    }

    public function payslip(): self
    {
        return $this->state([
            'type' => DocumentType::Payslips->value,
            'name' => null,
            'description' => null,
        ]);
    }

    public function taxReturn(): self
    {
        return $this->state([
            'type' => DocumentType::TaxReturn->value,
            'name' => null,
            'description' => null,
        ]);
    }
}
