<?php

declare(strict_types=1);

namespace App\MyCRM\Requests\Contacts;

class UpdatePersonSegmentationRequest extends UpdateContactSegmentationRequest
{
    public function resolveEndpoint(): string
    {
        return "/contact/person/{$this->id}/segmentation";
    }
}
