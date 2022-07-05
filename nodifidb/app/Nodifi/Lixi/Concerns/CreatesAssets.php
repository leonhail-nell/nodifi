<?php

namespace App\Nodifi\Lixi\Concerns;

use App\Http\Helpers\JsonApi\Resources;
use App\Models\Application\Asset;
use App\Nodifi\Lixi\LixiDataTransferObject;
use Illuminate\Support\Arr;

trait CreatesAssets
{
    protected function createAssetResource(LixiDataTransferObject $asset): Asset
    {
        return tap($this->getApplication()->assets()->create(
            Resources::getModel('assets')->forceFill($this->prepareAsset($asset))->toArray()
        ), fn (Asset $assetResource) => $this->setFamResource($asset->identifier(), $assetResource->getKey()));
    }

    protected function prepareAsset(LixiDataTransferObject $asset): array
    {
        return tap($asset->toNodifi(), function (&$data) {
            if (! blank($addressId = Arr::pull($data, 'address_id'))) {
                Arr::set($data, 'address_id', $this->getFamResource($addressId));
            }
        });
    }
}
