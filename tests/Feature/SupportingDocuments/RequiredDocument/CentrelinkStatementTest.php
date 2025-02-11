<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Application;
use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\BankStatement\CentrelinkStatement;
use PHPUnit\Framework\Attributes\Group;

#[Group('SupportingDocuments')]
class CentrelinkStatementTest extends IndividualDocumentTest
{
    protected static string $document = CentrelinkStatement::class;

    public static function requirementProvider(): array
    {
        return [
            'Required' => [
                fn () => Person::factory()->withCentrelinkIncome()->for(Application::factory())->create(),
                true,
            ],
            'Not required' => [
                fn () => Person::factory()->for(Application::factory())->create(),
                false,
            ],
        ];
    }
}
