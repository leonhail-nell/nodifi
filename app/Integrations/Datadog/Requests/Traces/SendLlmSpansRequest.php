<?php

declare(strict_types=1);

namespace App\Integrations\Datadog\Requests\Traces;

use App\Integrations\Datadog\Data\Traces\SendLlmSpansRequestData;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Plugins\HasTimeout;

/**
 * Sends LLM observability spans to Datadog.
 *
 * @see https://docs.datadoghq.com/llm_observability/instrumentation/api
 */
class SendLlmSpansRequest extends Request implements HasBody
{
    use HasJsonBody;
    use HasTimeout;

    protected Method $method = Method::POST;

    public function __construct(
        protected SendLlmSpansRequestData $data,
    ) {}

    public function resolveEndpoint(): string
    {
        return '/api/intake/llm-obs/v1/trace/spans';
    }

    protected function defaultBody(): array
    {
        return $this->data->toArray();
    }
}
