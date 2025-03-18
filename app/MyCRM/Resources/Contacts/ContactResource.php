<?php

declare(strict_types=1);

namespace App\MyCRM\Resources\Contacts;

use App\MyCRM\Data\Contacts\ContactSearchData;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Requests\Contacts\ContactSearchRequest;
use App\MyCRM\Resource;

abstract class ContactResource extends Resource
{
    public function contactSearch(ContactType $type, string $keyword): ContactSearchData
    {
        return ContactSearchData::fromResponse(
            $this->send(ContactSearchRequest::for(
                type: $type,
                keyword: $keyword,
            ))
        );
    }
}
