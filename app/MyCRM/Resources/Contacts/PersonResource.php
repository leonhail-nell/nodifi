<?php

declare(strict_types=1);

namespace App\MyCRM\Resources\Contacts;

use App\MyCRM\Data\Contacts\ContactSearchData;
use App\MyCRM\Data\Contacts\People as Data;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Requests\Contacts as Requests;

class PersonResource extends ContactResource
{
    public function get(int $id): Data\PersonContactData
    {
        return Data\PersonContactData::fromResponse(
            $this->send(new Requests\GetContactPersonRequest($id))
        );
    }

    public function search(string $keyword): ContactSearchData
    {
        return $this->contactSearch(ContactType::Person, $keyword);
    }
}
