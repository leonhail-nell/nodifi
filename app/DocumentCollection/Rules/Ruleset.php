<?php

declare(strict_types=1);

namespace App\DocumentCollection\Rules;

use App\DocumentCollection\Enums\DocumentType;
use App\Models\Application\Application;
use App\Models\Application\Business;
use App\Models\Application\Person;
use Illuminate\Validation\Rule;

final readonly class Ruleset
{
    public static function subjects(Application $application): array
    {
        return [
            'individuals' => [
                'array',
                'required_without:entities',
            ],
            'individuals.*.id' => [
                'required',
                Rule::exists(Person::class, 'id')->where('application_id', $application->id),
            ],
            'individuals.*.requestedDocuments' => [
                'required',
                'array',
            ],
            'individuals.*.requestedDocuments.*.type' => [
                'required',
                Rule::enum(DocumentType::class),
            ],
            'individuals.*.requestedDocuments.*.name' => [
                'string',
            ],
            'individuals.*.requestedDocuments.*.description' => [
                'nullable',
                'string',
            ],
            'entities' => [
                'array',
                'required_without:individuals',
            ],
            'entities.*.id' => [
                'required',
                Rule::exists(Business::class, 'id')->where('application_id', $application->id),
            ],
            'entities.*.requestedDocuments' => [
                'required',
                'array',
            ],
            'entities.*.requestedDocuments.*.type' => [
                'required',
                Rule::enum(DocumentType::class),
            ],
            'entities.*.requestedDocuments.*.name' => [
                'string',
            ],
            'entities.*.requestedDocuments.*.description' => [
                'nullable',
                'string',
            ],
        ];
    }
}
