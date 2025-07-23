<?php

declare(strict_types=1);

namespace App\Data;

use App\Enums\Crm;
use App\Models\Application\Group;
use App\Models\Application\Platform;
use Storage;

class NotificationThemeData
{
    public function __construct(
        public string $primaryColour,
        public string $accentColour,
        public ?string $logo,
    ) {}

    public static function fromGroup(Group $group): self
    {
        return new self(
            primaryColour: $group->settings->theme->primaryColour ?? config('platforms.nodifi.primary_colour'),
            accentColour: $group->settings->theme->tertiaryColour ?? config('platforms.nodifi.secondary_colour'),
            logo: NotificationThemeData::logo($group),
        );
    }

    public static function fromPlatform(Platform $platform): self
    {
        return match (true) {
            $platform->isAfx() => new self(
                primaryColour: config('platforms.afx.primary_colour'),
                accentColour: config('platforms.afx.tertiary_colour'),
                logo: global_asset('assets/img/asset-finance-exchange-dark.svg'),
            ),
            default => self::default(),
        };
    }

    public static function fromCrm(?Crm $crm): self
    {
        return match ($crm) {
            Crm::MyCRM => new self(
                primaryColour: '#001166',
                accentColour: '#001166',
                logo: global_asset('assets/img/mycrm.png'),
            ),
            Crm::NodifiCRM => new self(
                primaryColour: config('platforms.nodifi.primary_colour'),
                accentColour: config('platforms.nodifi.tertiary_colour'),
                logo: global_asset('assets/img/nodifi_crm.png'),
            ),
            default => self::default(),
        };
    }

    public static function default(): self
    {
        return new self(
            primaryColour: config('platforms.nodifi.primary_colour'),
            accentColour: config('platforms.nodifi.tertiary_colour'),
            logo: global_asset('assets/img/defaults/nodifi-logo-dark.svg'),
        );
    }

    private static function logo(Group $group): ?string
    {
        if ($group->settings->theme->largeDarkLogo) {
            return Storage::url($group->settings->theme->largeDarkLogo);
        }

        if ($group->settings->theme->logoPath) {
            return Storage::url($group->settings->theme->logoPath);
        }

        return null;
    }

    /**
     * @return array{primaryColour: string, accentColour: string, logo: ?string}
     */
    public function toArray(): array
    {
        return [
            'primaryColour' => $this->primaryColour,
            'accentColour' => $this->accentColour,
            'logo' => $this->logo,
        ];
    }
}
