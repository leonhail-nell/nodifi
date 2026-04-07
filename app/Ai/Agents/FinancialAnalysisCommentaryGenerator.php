<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use App\Ai\Concerns\DefaultMiddleware;
use Laravel\Ai\Attributes\MaxSteps;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasMiddleware;
use Laravel\Ai\Contracts\HasProviderOptions;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider(Lab::Gemini)]
#[Model('gemini-2.5-flash')]
#[MaxSteps(1)]
#[Temperature(1)]
class FinancialAnalysisCommentaryGenerator implements Agent, HasMiddleware, HasProviderOptions
{
    use DefaultMiddleware;
    use Promptable;

    public function instructions(): Stringable|string
    {
        return view('prompts.financial-analysis-commentary-instructions')->render();
    }

    public function providerOptions(Lab|string $provider): array
    {
        return [
            'thinkingBudget' => 0,
        ];
    }
}
