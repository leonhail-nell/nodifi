<?php

declare(strict_types=1);

namespace App\MyCRM\Resources\Contacts;

use App\MyCRM\Data\Contacts\ContactCreatedData;
use App\MyCRM\Data\Contacts\ContactSearchData;
use App\MyCRM\Data\Contacts\People as Data;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Requests\Contacts as Requests;

class PersonResource extends ContactResource
{
    public function create(Data\CreatePersonData $data): ContactCreatedData
    {
        return ContactCreatedData::fromResponse(
            $this->send(new Requests\CreatePersonContactRequest($data))
        );
    }

    public function update(int $id, Data\UpdatePersonData $data): bool
    {
        return $this->send(
            new Requests\UpdatePersonContactRequest($id, $data)
        )->successful();
    }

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

    /**
     * @param  string[]  $categories
     */
    public function segmentation(int $id, array $categories): bool
    {
        return $this->send(
            new Requests\UpdatePersonSegmentationRequest($id, $categories)
        )->successful();
    }
}
