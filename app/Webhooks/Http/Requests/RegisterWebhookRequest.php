<?php

declare(strict_types=1);

namespace App\Webhooks\Http\Requests;

use App\Enums\RequestHeader;
use App\Models\Application\Group;
use App\Webhooks\Enums\WebhookEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterWebhookRequest extends FormRequest
{
    /**
     * @return array <string, mixed>
     */
    public function rules(): array
    {
        return [
            /**
             * The URL to subscribe to
             *
             * @var string
             *
             * @example https://example.com/webhook
             */
            'url' => [
                'required',
                'url',
            ],
            /**
             * Key for signing
             *
             * @var string
             *
             * @example Aezuf5yiengeShohkeequ0ra2oweengu
             */
            'signing_key' => [
                'required',
                'string',
            ],
            /**
             * Events to send to this webhook
             *
             * @var string[]
             *
             * @example ["applications.updated"]
             */
            'events' => [
                'required',
                'array',
            ],

            'events.*' => [
                Rule::enum(WebhookEvent::class),
            ],
        ];
    }

    public function group(): ?Group
    {
        return $this->header(RequestHeader::NodifiGroupId->value) ? Group::find($this->header(RequestHeader::NodifiGroupId->value)) : $this->user()?->defaultGroup;
    }
}
