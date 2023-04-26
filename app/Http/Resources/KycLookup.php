<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Nodifi\Enum\RoleName;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\URL;

/**
 * @mixin \App\Models\Application\KycLookup
 */
class KycLookup extends JsonResource
{
    private Request $request;

    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $this->request = $request;

        $isAdmin = $this->request->user()->hasRole(RoleName::Admin);

        return [
            'id' => $this->guid,
            'entity' => $this->entity,
            'abn' => $this->abn,
            'acn' => $this->acn,
            'external_reference' => $this->when($isAdmin, $this->external_reference),
            'source' => $this->source->name,
            'status' => [
                'name' => $this->status->name,
                'final' => $this->status->isFinal(),
            ],
            'created_at' => $this->created_at->toDateTimeString(),
            'updated_at' => $this->updated_at->toDateTimeString(),
            'owner' => $this->when($isAdmin, User::make($this->owner)),
            'links' => [
                'self' => route('kyc.lookups.show', $this->resource),
                'pdf' => $this->when($report = $this->pdfReport(), $report),
                'tree' => $this->when($report = $this->treeReport(), $report),
            ],
        ];
    }

    private function pdfReport(): ?string
    {
        if (! $this->isComplete()) {
            return null;
        }

        return URL::tenantTemporarySignedRoute('kyc.reports.pdf.show', Date::now()->addMinutes(10), [
            'lookup' => $this->resource,
        ]);
    }

    private function treeReport(): ?string
    {
        if (! $this->isComplete()) {
            return null;
        }

        return URL::tenantTemporarySignedRoute('kyc.reports.tree.show', Date::now()->addMinutes(10), [
            'lookup' => $this->resource,
        ]);
    }
}
