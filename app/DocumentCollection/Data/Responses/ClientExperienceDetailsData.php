<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Responses;

use App\Data\Data;
use App\Documents\Concerns\RendersImages;
use App\Models\Application\DocumentCollectionRequest;
use App\Values\AustralianPhoneNumber;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;

#[TypeScript]
class ClientExperienceDetailsData extends Data
{
    use RendersImages;

    public function __construct(
        public string $brandColour,
        public string $brandLogo,
        public string $brokerName,
        public string $brokerEmail,
        public string $brokerPhone,
        public string $groupName,
        public ExistingRequestData $existingRequest,
    ) {}

    public static function fromDocumentCollectionRequest(DocumentCollectionRequest $request): self
    {
        $broker = $request->application->owner;

        $group = $request->application->group;

        return new self(
            brandColour: $group->settings->theme->primaryColour ?? config('platforms.nodifi.tertiary_colour'),
            brandLogo: self::groupDocumentLogoUrl($group),
            brokerName: $broker->name ?? '',
            brokerEmail: $broker->email ?? '',
            brokerPhone: AustralianPhoneNumber::format($broker->phone ?? ''),
            groupName: $group->name ?? '',
            existingRequest: ExistingRequestData::fromDocumentCollectionRequest($request),
        );
    }
}
