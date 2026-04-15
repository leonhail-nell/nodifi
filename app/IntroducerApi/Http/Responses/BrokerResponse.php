<?php

declare(strict_types=1);

namespace App\IntroducerApi\Http\Responses;

use App\User;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin User
 */
final class BrokerResponse extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            /**
             * The full name of the broker
             *
             * @var string
             *
             * @example John Ultimo
             */
            'name' => $this->name,

            /**
             * The email address of the broker
             *
             * @var string
             *
             * @example john@ultimo.finance
             */
            'email' => $this->email,

            /**
             * The phone number of the broker
             *
             * @var string
             *
             * @example 0400 123 456
             */
            'phone' => $this->phone,
        ];
    }
}
