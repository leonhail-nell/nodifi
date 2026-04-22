<?php

declare(strict_types=1);

namespace App\Ai\Contracts;

use Illuminate\Support\Collection;
use Laravel\Ai\Responses\AgentResponse;
use Laravel\Ai\Responses\StreamableAgentResponse;

interface MocksAgentCalls
{
    /**
     * @return Collection<int, covariant AgentResponse|StreamableAgentResponse>
     */
    public function mockResponses(): Collection;
}
