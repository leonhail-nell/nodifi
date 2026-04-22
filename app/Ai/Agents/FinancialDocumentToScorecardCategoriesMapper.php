<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use App\Ai\Concerns\DefaultMiddleware;
use App\Ai\Contracts\MocksAgentCalls;
use App\Ai\Fake\FakeStructuredAgentResponse;
use App\Calculators\Enums\FinancialScorecardImportCategory;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Illuminate\Support\Collection;
use Laravel\Ai\Attributes\MaxSteps;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Attributes\UseCheapestModel;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasMiddleware;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider(Lab::Gemini)]
#[UseCheapestModel()]
// This agent should not require steps.
#[MaxSteps(1)]
// https://ai.google.dev/gemini-api/docs/gemini-3#temperature
#[Temperature(1)]
class FinancialDocumentToScorecardCategoriesMapper implements Agent, HasMiddleware, HasStructuredOutput, MocksAgentCalls
{
    use DefaultMiddleware;
    use Promptable;

    public function instructions(): Stringable|string
    {
        return view('prompts.financial-document-to-scorecard-categories-mapper')->render();
    }

    public function schema(JsonSchema $schema): array
    {
        $scorecardCategorySchema = $schema
            ->string()
            ->enum(['None', ...array_column(FinancialScorecardImportCategory::cases(), 'value')])
            ->required();

        // This schema is recursive, but for simplicity it is hardcoded to a
        // maximum of four levels. This maximum depth matches the
        // agent's prompt.
        return [
            'years' => $schema->array()->items($schema->object([
                'year' => $schema->string()->required(),
                'categories' => $schema->array()->items($schema->object([
                    'title' => $schema->string()->required(),
                    'categories' => $schema->array()->items($schema->object([
                        'title' => $schema->string()->required(),
                        'categories' => $schema->array()->items($schema->object([
                            'title' => $schema->string()->required(),
                            'categories' => $schema->array()->items($schema->object([
                                'title' => $schema->string()->required(),
                                'values' => $schema->array()->items($schema->object([
                                    'title' => $schema->string()->required(),
                                    'value' => $schema->number()->required(),
                                    'scorecardCategory' => $scorecardCategorySchema,
                                ]))->required(),
                            ]))->required(),
                            'values' => $schema->array()->items($schema->object([
                                'title' => $schema->string()->required(),
                                'value' => $schema->number()->required(),
                                'scorecardCategory' => $scorecardCategorySchema,
                            ]))->required(),
                        ]))->required(),
                        'values' => $schema->array()->items($schema->object([
                            'title' => $schema->string()->required(),
                            'value' => $schema->number()->required(),
                            'scorecardCategory' => $scorecardCategorySchema,
                        ]))->required(),
                    ]))->required(),
                    'values' => $schema->array()->items($schema->object([
                        'title' => $schema->string()->required(),
                        'value' => $schema->number()->required(),
                        'scorecardCategory' => $scorecardCategorySchema,
                    ]))->required(),
                ]))->required(),
            ]))->required(),
        ];
    }

    public function mockResponses(): Collection
    {
        return collect([
            FakeStructuredAgentResponse::fromFixture('tests/Fixtures/ai/financial-document-to-scorecard-categories-mapper-example-a.json'),
            FakeStructuredAgentResponse::fromFixture('tests/Fixtures/ai/financial-document-to-scorecard-categories-mapper-example-b.json'),
        ]);
    }
}
