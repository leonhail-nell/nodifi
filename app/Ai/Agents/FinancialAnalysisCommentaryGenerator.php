<?php

declare(strict_types=1);

namespace App\Ai\Agents;

use App\Ai\Concerns\DefaultMiddleware;
use App\Ai\Contracts\MocksAgentCalls;
use App\Ai\Fake\FakeStreamableAgentResponse;
use Illuminate\Support\Collection;
use Laravel\Ai\Attributes\MaxSteps;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Attributes\Temperature;
use Laravel\Ai\Attributes\UseCheapestModel;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasMiddleware;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Promptable;

#[Provider(Lab::Gemini)]
#[UseCheapestModel]
#[MaxSteps(1)]
#[Temperature(1)]
final class FinancialAnalysisCommentaryGenerator implements Agent, HasMiddleware, MocksAgentCalls
{
    use DefaultMiddleware;
    use Promptable;

    public function instructions(): string
    {
        return view('prompts.financial-analysis-commentary-instructions')->render();
    }

    public function mockResponses(): Collection
    {
        return collect([
            FakeStreamableAgentResponse::withText('Foo bar baz.'),
            FakeStreamableAgentResponse::withText('Lorem ipsum dolor sit amet.'),
        ]);
    }
}
