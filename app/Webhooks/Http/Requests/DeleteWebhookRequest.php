<?php

declare(strict_types=1);

namespace App\Webhooks\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeleteWebhookRequest extends FormRequest
{
    /**
     * @return array <string, mixed>
     */
    public function rules(): array
    {
        return [];
    }
}
