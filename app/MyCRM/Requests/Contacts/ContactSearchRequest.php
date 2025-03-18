<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

use App\MyCRM\Enums\ContactType;
use App\MyCRM\Request;
use Saloon\Enums\Method;

abstract class ContactSearchRequest extends Request
{
    protected Method $method = Method::GET;

    public function __construct(protected string $keyword) {}

    public static function for(ContactType $type, string $keyword): self
    {
        return match ($type) {
            ContactType::Person => new ContactPersonSearchRequest($keyword),
            ContactType::Entity => new ContactEntitySearchRequest($keyword),
        };
    }

    protected function defaultQuery(): array
    {
        return [
            'keyword' => $this->keyword,
        ];
    }
}
