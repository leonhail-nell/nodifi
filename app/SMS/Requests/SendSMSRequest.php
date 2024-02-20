<?php

namespace App\SMS\Requests;

use App\SMS\Connector\MagicSMSConnector;
use Illuminate\Support\Str;
use Saloon\Contracts\Body\HasBody;
use Saloon\Enums\Method;
use Saloon\Http\Request;
use Saloon\Traits\Body\HasJsonBody;
use Saloon\Traits\Request\HasConnector;

class SendSMSRequest extends Request implements HasBody
{
    use HasConnector;
    use HasJsonBody;

    protected ?string $connector = MagicSMSConnector::class;

    protected Method $method = Method::POST;

    public function __construct(
        private readonly string $to,
        private readonly string $message,
        private readonly string $senderId = 'Nodifi',
    ) {
    }

    public function defaultHeaders(): array
    {
        return [
            'apikey' => config('sms.api_key'),
        ];
    }

    public function resolveEndpoint(): string
    {
        return '/sms/send';
    }

    protected function defaultBody(): array
    {
        return [
            'mobile_number' => Str::of($this->to)->toMobileNumber()->toString(),
            'sms_text' => $this->message,
            'sender_id' => $this->senderId,
        ];
    }
}
