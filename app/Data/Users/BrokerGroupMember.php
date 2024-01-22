<?php

declare(strict_types=1);

namespace App\Data\Users;

use App\Data\Data;
use App\OpenApi\Builders\PropertiesBuilder;
use App\OpenApi\Concerns\ResolvesOpenApiSchema;
use App\OpenApi\OpenApi;
use App\OpenApi\Values\Schema;
use App\User;

class BrokerGroupMember extends Data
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

    public static function openApiSchema(): Schema
    {
        return OpenApi::schema(
            class_basename(static::class),
            function (PropertiesBuilder $builder) {
                $builder->body('name')->string()->example('Jane Smith')->required();
                $builder->body('title')->string()->example('Credit Representative')->required();
                $builder->body('email')->string()->example('jane.smith@lmg.broker')->required();
                $builder->body('phone')->string()->example('0412 345 678')->required();
                $builder->body('address')->string()->example('123 Fake Street, Adelaide SA 5000')->required();
                $builder->body('photo')->string()->example('https://path/to/photo.png')->required();
            }
        );
    }
}
