<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum StreetType: string implements HasLabel
{
    use Labellable;

    case Street = 'Street';

    case Road = 'Road';

    case Avenue = 'Avenue';

    case Crescent = 'Crescent';

    case Drive = 'Drive';

    case Alley = 'Alley';

    case Arcade = 'Arcade';

    case Boulevard = 'Boulevard';

    case Bend = 'Bend';

    case Bypass = 'Bypass';

    case Brace = 'Brace';

    case Court = 'Court';

    case Circuit = 'Circuit';

    case Chase = 'Chase';

    case Circle = 'Circle';

    case Close = 'Close';

    case Concourse = 'Concourse';

    case Corner = 'Corner';

    case Circus = 'Circus';

    case Crossing = 'Crossing';

    case Corso = 'Corso';

    case Centre = 'Centre';

    case Cove = 'Cove';

    case Causeway = 'Causeway';

    case Driveway = 'Driveway';

    case Entrance = 'Entrance';

    case Esplanade = 'Esplanade';

    case Expressway = 'Expressway';

    case Fairway = 'Fairway';

    case Frontage = 'Frontage';

    case Freeway = 'Freeway';

    case Garden = 'Garden';

    case Gardens = 'Gardens';

    case Glade = 'Glade';

    case Glen = 'Glen';

    case Grange = 'Grange';

    case Ground = 'Ground';

    case Green = 'Green';

    case Gate = 'Gate';

    case Grove = 'Grove';

    case Heights = 'Heights';

    case Highway = 'Highway';

    case Junction = 'Junction';

    case Key = 'Key';

    case Lane = 'Lane';

    case Link = 'Link';

    case Loop = 'Loop';

    case Mall = 'Mall';

    case Mews = 'Mews';

    case Motorway = 'Motorway';

    case Nook = 'Nook';

    case Outlook = 'Outlook';

    case Place = 'Place';

    case Parade = 'Parade';

    case Plaza = 'Plaza';

    case Point = 'Point';

    case Promenade = 'Promenade';

    case Pass = 'Pass';

    case Port = 'Port';

    case Path = 'Path';

    case Parkway = 'Parkway';

    case Quadrant = 'Quadrant';

    case Quadrangle = 'Quadrangle';

    case Quay = 'Quay';

    case Ridge = 'Ridge';

    case Roadway = 'Roadway';

    case Reserve = 'Reserve';

    case Rise = 'Rise';

    case Round = 'Round';

    case Row = 'Row';

    case Rest = 'Rest';

    case Retreat = 'Retreat';

    case Route = 'Route';

    case RightOfWay = 'RightOfWay';

    case Siding = 'Siding';

    case Square = 'Square';

    case Terrace = 'Terrace';

    case Track = 'Track';

    case Trail = 'Trail';

    case Tollway = 'Tollway';

    case View = 'View';

    case Way = 'Way';

    case Walk = 'Walk';

    case Walkway = 'Walkway';

    case Wynd = 'Wynd';

    public function label(): string
    {
        return match ($this) {
            static::RightOfWay => 'Right Of Way',
            default => $this->value
        };
    }
}
