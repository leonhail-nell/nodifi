<?php

declare(strict_types=1);

namespace App\MyCRM\Resources\Contacts;

use App\MyCRM\Data\Contacts\ContactCreatedData;
use App\MyCRM\Data\Contacts\ContactSearchData;
use App\MyCRM\Data\Contacts\Entities as Data;
use App\MyCRM\Enums\ContactType;
use App\MyCRM\Requests\Contacts as Requests;

class EntityResource extends ContactResource
{
    public function create(Data\CreateEntityData $data): ContactCreatedData
    {
        return ContactCreatedData::fromResponse(
            $this->send(new Requests\CreateEntityContactRequest($data))
        );
    }

    public function update(int $id, Data\UpdateEntityData $data): bool
    {
        return $this->send(
            new Requests\UpdateEntityContactRequest($id, $data)
        )->successful();
    }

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

    /**
     * @param  string[]  $categories
     */
    public function segmentation(int $id, array $categories): bool
    {
        return $this->send(
            new Requests\UpdateEntitySegmentationRequest($id, $categories)
        )->successful();
    }
}
