<?php

declare(strict_types=1);

namespace App\MyCRM\Resources\Contacts;

use App\MyCRM\Data\Contacts\ContactSearchData;
use App\MyCRM\Data\Contacts\Entities as Data;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Requests\Contacts\Entities as Requests;

class EntityResource extends ContactResource
{
    public function get(int $id): Data\EntityContactData
    {
        return Data\EntityContactData::fromResponse(
            $this->send(new Requests\GetContactEntityRequest($id))
        );
    }

    public function search(string $keyword): ContactSearchData
    {
        return $this->contactSearch(ContactType::Entity, $keyword);
    }
}
