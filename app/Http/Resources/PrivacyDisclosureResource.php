<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Application\PrivacyDisclosure;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\Application\PrivacyDisclosure
 */
class PrivacyDisclosureResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status->name,
            'signed' => $this->isSigned(),
            'signed_at' => $this->signed_at?->toJSON(),
            'sent_at' => $this->sent_at?->toJSON(),
            'expires_at' => $this->created_at->addDays(PrivacyDisclosure::EXPIRATION_DAYS)->toDateString(),
        ];
    }
}
