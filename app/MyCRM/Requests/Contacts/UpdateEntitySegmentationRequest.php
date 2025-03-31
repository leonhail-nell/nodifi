<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

class UpdateEntitySegmentationRequest extends UpdateContactSegmentationRequest
{
    public function resolveEndpoint(): string
    {
        return "/contact/entity/{$this->id}/segmentation";
    }
}
