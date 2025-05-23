<?php

declare(strict_types=1);

namespace App\Equifax\Enums;

use App\TypeScriptTransformer\AsConstEnumTransformer;
use ArchTech\Enums\From;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
enum StreetType: string
{
    use From;

    case Access = 'ACCS';

    case Alley = 'ALLY';

    case Alleyway = 'ALWY';

    case Amble = 'AMBL';

    case Anchorage = 'ANCG';

    case Approach = 'APP';

    case Arcade = 'ARC';

    case Artery = 'ART';

    case Avenue = 'AVE';

    case Basin = 'BASN';

    case Beach = 'BCH';

    case Bend = 'BEND';

    case Block = 'BLK';

    case Boulevard = 'BVD';

    case Brace = 'BRCE';

    case Brae = 'BRAE';

    case Break = 'BRK';

    case Bridge = 'BDGE';

    case Broadway = 'BDWY';

    case Brow = 'BROW';

    case Bypass = 'BYPA';

    case Byway = 'BYWY';

    case Causeway = 'CAUS';

    case Centre = 'CTR';

    case Centreway = 'CNWY';

    case Chase = 'CH';

    case Circle = 'CIR';

    case Circlet = 'CLT';

    case Circuit = 'CCT';

    case Circus = 'CRCS';

    case Close = 'CL';

    case Colonnade = 'CLDE';

    case Common = 'CMMN';

    case Concourse = 'CON';

    case Copse = 'CPS';

    case Corner = 'CNR';

    case Corso = 'CSO';

    case Court = 'CT';

    case Courtyard = 'CTYD';

    case Cove = 'COVE';

    case Crescent = 'CRES';

    case Crest = 'CRST';

    case Cross = 'CRSS';

    case Crossing = 'CRSG';

    case Crossroad = 'CRD';

    case Crossway = 'COWY';

    case Cruiseway = 'CUWY';

    case CulDeSac = 'CDS';

    case Cutting = 'CTTG';

    case Dale = 'DALE';

    case Dell = 'DELL';

    case Deviation = 'DEVN';

    case Dip = 'DIP';

    case Distributor = 'DSTR';

    case Drive = 'DR';

    case Driveway = 'DRWY';

    case Edge = 'EDGE';

    case END = 'ELB';

    case Entrance = 'ENT';

    case Esplanade = 'ESP';

    case Estate = 'EST';

    case Expressway = 'EXP';

    case Extension = 'EXTN';

    case Fairway = 'FAWY';

    case FireTrack = 'FTRK';

    case FireTrail = 'FITR';

    case Flat = 'FLAT';

    case Follow = 'FOLW';

    case Footway = 'FTWY';

    case Foreshore = 'FSHR';

    case Formation = 'FORM';

    case Freeway = 'FWY';

    case Front = 'FRNT';

    case Frontage = 'FRTG';

    case Gap = 'GAP';

    case Garden = 'GDN';

    case Gardens = 'GDNS';

    case Gate = 'GTE';

    case Gates = 'GTES';

    case Glade = 'GLD';

    case Glen = 'GLEN';

    case Grange = 'GRA';

    case Green = 'GRN';

    case Ground = 'GRND';

    case Grove = 'GR';

    case Gully = 'GLY';

    case Heights = 'HTS';

    case Highroad = 'HRD';

    case Highway = 'HWY';

    case Hill = 'HILL';

    case Interchange = 'INTG';

    case Intersection = 'INTN';

    case Junction = 'JNC';

    case Key = 'KEY';

    case Landing = 'LDG';

    case Lane = 'LANE';

    case Laneway = 'LNWY';

    case Lees = 'LEES';

    case Line = 'LNE';

    case Link = 'LINK';

    case Little = 'LT';

    case Lookout = 'LKT';

    case Loop = 'LOOP';

    case Lower = 'LWR';

    case Mall = 'MALL';

    case Meander = 'MNDR';

    case Mew = 'MEW';

    case Mews = 'MEWS';

    case Motorway = 'MWY';

    case Mount = 'MT';

    case Nook = 'NOOK';

    case Outlook = 'OTLK';

    case Parade = 'PDE';

    case Park = 'PARK';

    case Parklands = 'PKLD';

    case Parkway = 'PKWY';

    case Part = 'PART';

    case Pass = 'PASS';

    case Path = 'PATH';

    case Pathway = 'PHWY';

    case Piazza = 'PIAZ';

    case Place = 'PL';

    case Plateau = 'PLAT';

    case Plaza = 'PLZA';

    case Pocket = 'PKT';

    case Point = 'PNT';

    case Port = 'PORT';

    case Promenade = 'PROM';

    case Quad = 'QUAD';

    case Quadrangle = 'QDGL';

    case Quadrant = 'QDRT';

    case Quay = 'QY';

    case Quays = 'QYS';

    case Ramble = 'RMBL';

    case Ramp = 'RAMP';

    case Range = 'RNGE';

    case Reach = 'RCH';

    case Reserve = 'RES';

    case Rest = 'REST';

    case Retreat = 'RTT';

    case Ride = 'RIDE';

    case Ridge = 'RDGE';

    case Ridgeway = 'RGWY';

    case RightOfWay = 'ROWY';

    case Ring = 'RING';

    case Rise = 'RISE';

    case River = 'RVR';

    case Riverway = 'RVWY';

    case Riviera = 'RVRA';

    case Road = 'RD';

    case Roads = 'RDS';

    case Roadside = 'RDSD';

    case Roadway = 'RDWY';

    case Ronde = 'RNDE';

    case Rosebowl = 'RSBL';

    case Rotary = 'RTY';

    case Round = 'RND';

    case Route = 'RTE';

    case Row = 'ROW';

    case Rue = 'RUE';

    case Run = 'RUN';

    case ServiceWay = 'SWY';

    case Siding = 'SDNG';

    case Slope = 'SLPE';

    case Sound = 'SND';

    case Spur = 'SPUR';

    case Square = 'SQ';

    case Stairs = 'STRS';

    case StateHighway = 'SHWY';

    case Steps = 'STPS';

    case Strand = 'STRA';

    case Street = 'ST';

    case Strip = 'STRP';

    case Subway = 'SBWY';

    case Tarn = 'TARN';

    case Terrace = 'TCE';

    case Thoroughfare = 'THOR';

    case Tollway = 'TLWY';

    case Top = 'TOP';

    case Tor = 'TOR';

    case Towers = 'TWRS';

    case Track = 'TRK';

    case Trail = 'TRL';

    case Trailer = 'TRLR';

    case Triangle = 'TRI';

    case Trunkway = 'TKY';

    case TURN = 'TURN';

    case Underpass = 'UPAS';

    case Upper = 'UPR';

    case Vale = 'VALE';

    case Viaduct = 'VDCT';

    case View = 'VIEW';

    case Villas = 'VLLS';

    case Vista = 'VSTA';

    case Wade = 'WADE';

    case Walk = 'WALK';

    case Walkway = 'WKWY';

    case Way = 'WAY';

    case Wharf = 'WHRF';

    case Wynd = 'WYND';

    case Yard = 'YARD';
}
