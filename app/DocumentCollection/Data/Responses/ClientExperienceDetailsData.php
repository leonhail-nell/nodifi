<?php

declare(strict_types=1);

namespace App\DocumentCollection\Data\Responses;

use App\Data\Data;
use App\Documents\Concerns\RendersImages;
use App\Models\Application\Application;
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
    ) {}

    public static function fromApplication(Application $application): self
    {
        $broker = $application->owner;

        $group = $application->group;

        return new self(
            brandColour: $group->settings->theme->primaryColour ?? config('platforms.nodifi.tertiary_colour'),
            brandLogo: self::groupPortalLogoUrl($group),
            brokerName: $broker->name ?? '',
            brokerEmail: $broker->email ?? '',
            brokerPhone: AustralianPhoneNumber::format($broker->phone ?? ''),
            groupName: $group->name ?? '',
        );
    }
}
