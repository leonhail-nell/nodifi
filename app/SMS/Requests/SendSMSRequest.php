<?php

namespace App\SMS\Requests;

use App\SMS\Connector\MagicSMSConnector;
use Illuminate\Support\Str;
use Sammyjo20\Saloon\Http\SaloonRequest;
use Sammyjo20\Saloon\Traits\Plugins\HasJsonBody;

class SendSMSRequest extends SaloonRequest
{
    use HasJsonBody;

    protected ?string $connector = MagicSMSConnector::class;

    protected ?string $method = 'POST';

    public function __construct(
        private readonly string $to,
        private readonly string $message,
        private readonly string $senderId = 'Nodifi'
    ) {
    }

    public function defaultHeaders(): array
    {
        return [
            'apikey' => config('sms.api_key'),
        ];
    }

    public function defineEndpoint(): string
    {
        return '/sms/send';
    }

    public function defaultData(): array
    {
        return [
            'mobile_number' => Str::of($this->to)->toMobileNumber()->toString(),
            'sms_text' => $this->message,
            'sender_id' => $this->senderId,
        ];
    }
}
