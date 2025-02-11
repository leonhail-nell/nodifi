<?php

namespace Tests\Feature\SupportingDocuments\RequiredDocument;

use App\Models\Application\Application;
use App\Models\Application\Loan;
use App\Models\Application\Person;
use App\SupportingDocuments\RequiredDocument\BankStatement\BankStatement;
use PHPUnit\Framework\Attributes\Group;

#[Group('SupportingDocuments')]
class BankStatementTest extends IndividualDocumentTest
{
    protected static string $document = BankStatement::class;

    public static function requirementProvider(): array
    {
        return [
            'Required' => [
                fn () => Person::factory()->for(Application::factory()->has(Loan::factory()->unsecured()))->create(),
                true,
            ],
            'Not required' => [
                fn () => Person::factory()->for(Application::factory()->has(Loan::factory()))->create(),
                false,
            ],
        ];
    }
}
