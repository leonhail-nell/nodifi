<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use App\Ai\Concerns\DefaultMiddleware;
use Illuminate\Contracts\JsonSchema\JsonSchema;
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
class ScorecardCategoriesMapper implements Agent, HasMiddleware, HasStructuredOutput
{
    use DefaultMiddleware;
    use Promptable;

    public function instructions(): Stringable|string
    {
        return view('prompts.scorecard-categories-mapper')->render();
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'Data' => $schema->array()->items($schema->object([
                'Year' => $schema->string()->required(),
                'Output Categories' => $schema->array()->items($schema->object([
                    'Title' => $schema->string()->required(),
                    'Input Categories' => $schema->array()->items($schema->object([
                        'Id' => $schema->string()->required(),
                        'Title' => $schema->string()->required(),
                        'Value' => $schema->number()->required(),
                    ]))->required(),
                ]))->required(),
            ]))->required(),
        ];
    }
}
