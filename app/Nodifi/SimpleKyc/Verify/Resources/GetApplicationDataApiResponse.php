<?php

declare(strict_types=1);

namespace App\Nodifi\SimpleKyc\Verify\Resources;

use App\Nodifi\Concerns\Makeable;
use App\Nodifi\Enum\Kyc\SimpleKyc\ResponseCode;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Spatie\DataTransferObject\FlexibleDataTransferObject;

class GetApplicationDataApiResponse extends FlexibleDataTransferObject
{
    use Makeable;

    public bool $response;

    public string $message;

    public string $responseCode;

    public string $applicationId;

    public GetApplicationData $data;

    public function businessOverview(): EntityDetails
    {
        return $this->data->businessOverview;
    }

    public function entitiesDetail(): ?EntityDetail
    {
        return collect($this->data->entitiesDetail)
            ->where('entityDetails.legalBusinessName', $this->businessOverview()->legalBusinessName)
            ->first();
    }

    public function abnRegistered(): ?CarbonInterface
    {
        return collect($this->entitiesDetail()?->abrHistoricalDetails->abnStatus)
            ->where('value', 'Active')
            ->first()
            ?->effectiveFrom;
    }

    public function gstRegistered(): ?CarbonInterface
    {
        return collect($this->entitiesDetail()?->abrHistoricalDetails->gst)
            ->where('value', 'Registered')
            ->first()
            ?->effectiveFrom;
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Nodifi\SimpleKyc\Verify\Resources\OfficerRole>
     */
    public function directors(): Collection
    {
        return collect($this->entitiesDetail()?->officerRoles)
            ->filter(fn (OfficerRole $officer) => $officer->officerRole->contains('Director'));
    }

    /**
     * @return \Illuminate\Support\Collection<int, \App\Nodifi\SimpleKyc\Verify\Resources\Shareholder>
     */
    public function shareholders(): Collection
    {
        return collect($this->entitiesDetail()?->ownershipStructure?->shareholders);
    }

    public function isComplete(): bool
    {
        return ResponseCode::fromResponseCode($this->responseCode) === ResponseCode::SKYC_200;
    }
}
