<?php

declare(strict_types=1);

namespace App\Data\Users;

use App\Data\Data;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\Contracts\HasOpenApiSchema;
use App\User;

class BrokerGroupMember extends Data implements HasOpenApiSchema
{
    use ResolvesOpenApiSchema;

    public function __construct(
        public string $name,
        public string $title,
        public string $email,
        public string $phone,
        public string $address,
        public string $photo,
    ) {
    }

    public static function fromUser(User $user)
    {
        return new static(
            name: $user->preferred_name ?: trim(sprintf('%s %s', $user->first_name, $user->last_name)) ?: '',
            title: $user->title ?: '',
            email: $user->email,
            phone: $user->phone ?: '',
            address: $user->address ?: '',
            photo: $user->photoPath(),
        );
    }
}
