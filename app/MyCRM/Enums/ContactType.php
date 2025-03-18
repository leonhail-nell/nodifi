<?php

declare(strict_types=1);

namespace App\MyCRM\Enums;

use InvalidArgumentException;

enum ContactType: string
{
    case Entity = 'Entity';

    case Person = 'Person';

    /**
     * @param  array<string, mixed>  $entity
     *
     * @throws \InvalidArgumentException
     */
    public static function fromContact(array $entity): static
    {
        return match (true) {
            array_key_exists('personId', $entity) => self::Person,
            array_key_exists('entityId', $entity) => self::Entity,
            default => throw new InvalidArgumentException('Unable to determine contact type.'),
        };
    }
}
