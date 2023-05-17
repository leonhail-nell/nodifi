<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum Country: string implements HasLabel
{
    use Labellable;

    case AU = 'AU';

    case GB = 'GB';

    case US = 'US';

    case AF = 'AF';

    case AL = 'AL';

    case DZ = 'DZ';

    case AS = 'AS';

    case AD = 'AD';

    case AO = 'AO';

    case AI = 'AI';

    case AQ = 'AQ';

    case AG = 'AG';

    case AR = 'AR';

    case AM = 'AM';

    case AW = 'AW';

    case AT = 'AT';

    case AZ = 'AZ';

    case BS = 'BS';

    case BH = 'BH';

    case BD = 'BD';

    case BB = 'BB';

    case BY = 'BY';

    case BE = 'BE';

    case BZ = 'BZ';

    case BJ = 'BJ';

    case BM = 'BM';

    case BT = 'BT';

    case BO = 'BO';

    case BA = 'BA';

    case BW = 'BW';

    case BV = 'BV';

    case BR = 'BR';

    case IO = 'IO';

    case BN = 'BN';

    case BG = 'BG';

    case BF = 'BF';

    case BI = 'BI';

    case KH = 'KH';

    case CM = 'CM';

    case CA = 'CA';

    case CV = 'CV';

    case KY = 'KY';

    case CF = 'CF';

    case TD = 'TD';

    case CL = 'CL';

    case CN = 'CN';

    case CX = 'CX';

    case CC = 'CC';

    case CO = 'CO';

    case KM = 'KM';

    case CG = 'CG';

    case CD = 'CD';

    case CK = 'CK';

    case CR = 'CR';

    case CI = 'CI';

    case HR = 'HR';

    case CU = 'CU';

    case CY = 'CY';

    case CZ = 'CZ';

    case DK = 'DK';

    case DJ = 'DJ';

    case DM = 'DM';

    case DO = 'DO';

    case TL = 'TL';

    case EC = 'EC';

    case EG = 'EG';

    case SV = 'SV';

    case GQ = 'GQ';

    case ER = 'ER';

    case EE = 'EE';

    case ET = 'ET';

    case FK = 'FK';

    case FO = 'FO';

    case FJ = 'FJ';

    case FI = 'FI';

    case FR = 'FR';

    case GF = 'GF';

    case PF = 'PF';

    case TF = 'TF';

    case GA = 'GA';

    case GM = 'GM';

    case GE = 'GE';

    case DE = 'DE';

    case GH = 'GH';

    case GI = 'GI';

    case GR = 'GR';

    case GL = 'GL';

    case GD = 'GD';

    case GP = 'GP';

    case GU = 'GU';

    case GT = 'GT';

    case GY = 'GY';

    case GG = 'GG';

    case GN = 'GN';

    case GW = 'GW';

    case HT = 'HT';

    case HM = 'HM';

    case VA = 'VA';

    case HN = 'HN';

    case HK = 'HK';

    case HU = 'HU';

    case IS = 'IS';

    case IN = 'IN';

    case ID = 'ID';

    case IR = 'IR';

    case IQ = 'IQ';

    case IE = 'IE';

    case IM = 'IM';

    case IL = 'IL';

    case IT = 'IT';

    case JM = 'JM';

    case JP = 'JP';

    case JE = 'JE';

    case JO = 'JO';

    case KZ = 'KZ';

    case KE = 'KE';

    case KI = 'KI';

    case KP = 'KP';

    case KR = 'KR';

    case KW = 'KW';

    case KG = 'KG';

    case LA = 'LA';

    case LV = 'LV';

    case LB = 'LB';

    case LS = 'LS';

    case LR = 'LR';

    case LY = 'LY';

    case LI = 'LI';

    case LT = 'LT';

    case LU = 'LU';

    case MO = 'MO';

    case MK = 'MK';

    case MG = 'MG';

    case MW = 'MW';

    case MY = 'MY';

    case MV = 'MV';

    case ML = 'ML';

    case MT = 'MT';

    case MH = 'MH';

    case MQ = 'MQ';

    case MR = 'MR';

    case MU = 'MU';

    case YT = 'YT';

    case MX = 'MX';

    case FM = 'FM';

    case MD = 'MD';

    case MC = 'MC';

    case MN = 'MN';

    case ME = 'ME';

    case MS = 'MS';

    case MA = 'MA';

    case MZ = 'MZ';

    case MM = 'MM';

    case NA = 'NA';

    case NR = 'NR';

    case NP = 'NP';

    case NL = 'NL';

    case AN = 'AN';

    case NC = 'NC';

    case NZ = 'NZ';

    case NI = 'NI';

    case NE = 'NE';

    case NG = 'NG';

    case NU = 'NU';

    case NF = 'NF';

    case MP = 'MP';

    case NO = 'NO';

    case OM = 'OM';

    case PK = 'PK';

    case PW = 'PW';

    case PS = 'PS';

    case PA = 'PA';

    case PG = 'PG';

    case PY = 'PY';

    case PE = 'PE';

    case PH = 'PH';

    case PN = 'PN';

    case PL = 'PL';

    case PT = 'PT';

    case PR = 'PR';

    case QA = 'QA';

    case RE = 'RE';

    case RO = 'RO';

    case RU = 'RU';

    case RW = 'RW';

    case BL = 'BL';

    case SH = 'SH';

    case KN = 'KN';

    case LC = 'LC';

    case MF = 'MF';

    case PM = 'PM';

    case VC = 'VC';

    case WS = 'WS';

    case SM = 'SM';

    case ST = 'ST';

    case SA = 'SA';

    case SN = 'SN';

    case SC = 'SC';

    case SL = 'SL';

    case SG = 'SG';

    case SK = 'SK';

    case SI = 'SI';

    case SB = 'SB';

    case SO = 'SO';

    case ZA = 'ZA';

    case GS = 'GS';

    case ES = 'ES';

    case LK = 'LK';

    case SD = 'SD';

    case SR = 'SR';

    case SJ = 'SJ';

    case SZ = 'SZ';

    case SE = 'SE';

    case CH = 'CH';

    case SY = 'SY';

    case TW = 'TW';

    case TJ = 'TJ';

    case TZ = 'TZ';

    case TH = 'TH';

    case TG = 'TG';

    case TK = 'TK';

    case TO = 'TO';

    case TT = 'TT';

    case TN = 'TN';

    case TR = 'TR';

    case TM = 'TM';

    case TC = 'TC';

    case TV = 'TV';

    case UG = 'UG';

    case UA = 'UA';

    case AE = 'AE';

    case UM = 'UM';

    case UY = 'UY';

    case UZ = 'UZ';

    case VU = 'VU';

    case VE = 'VE';

    case VN = 'VN';

    case VG = 'VG';

    case VI = 'VI';

    case WF = 'WF';

    case EH = 'EH';

    case YE = 'YE';

    case YU = 'YU';

    case ZM = 'ZM';

    case ZW = 'ZW';

    public function label(): string
    {
        return match ($this) {
            static::AU => 'Australia',
            static::GB => 'United Kingdom',
            static::US => 'United States',
            static::AF => 'Afghanistan',
            static::AL => 'Albania',
            static::DZ => 'Algeria',
            static::AS => 'American Samoa',
            static::AD => 'Andorra',
            static::AO => 'Angola',
            static::AI => 'Anguilla',
            static::AQ => 'Antarctica',
            static::AG => 'Antigua And Barbuda',
            static::AR => 'Argentina',
            static::AM => 'Armenia',
            static::AW => 'Aruba',
            static::AT => 'Austria',
            static::AZ => 'Azerbaijan',
            static::BS => 'Bahamas',
            static::BH => 'Bahrain',
            static::BD => 'Bangladesh',
            static::BB => 'Barbados',
            static::BY => 'Belarus',
            static::BE => 'Belgium',
            static::BZ => 'Belize',
            static::BJ => 'Benin',
            static::BM => 'Bermuda',
            static::BT => 'Bhutan',
            static::BO => 'Bolivia',
            static::BA => 'Bosnia And Herzegovina',
            static::BW => 'Botswana',
            static::BV => 'Bouvet Island',
            static::BR => 'Brazil',
            static::IO => 'British Indian Ocean Territory',
            static::BN => 'Brunei Darussalam',
            static::BG => 'Bulgaria',
            static::BF => 'Burkina Faso',
            static::BI => 'Burundi',
            static::KH => 'Cambodia',
            static::CM => 'Cameroon',
            static::CA => 'Canada',
            static::CV => 'Cape Verde',
            static::KY => 'Cayman Islands',
            static::CF => 'Central African Republic',
            static::TD => 'Chad',
            static::CL => 'Chile',
            static::CN => 'China',
            static::CX => 'Christmas Island',
            static::CC => 'Cocos (keeling) Islands',
            static::CO => 'Colombia',
            static::KM => 'Comoros',
            static::CG => 'Congo',
            static::CD => 'Congo, The Democratic Republic Of The',
            static::CK => 'Cook Islands',
            static::CR => 'Costa Rica',
            static::CI => "Cóte D'ivoire",
            static::HR => 'Croatia',
            static::CU => 'Cuba',
            static::CY => 'Cyprus',
            static::CZ => 'Czech Republic',
            static::DK => 'Denmark',
            static::DJ => 'Djibouti',
            static::DM => 'Dominica',
            static::DO => 'Dominican Republic',
            static::TL => 'East Timor',
            static::EC => 'Ecuador',
            static::EG => 'Egypt',
            static::SV => 'El Salvador',
            static::GQ => 'Equatorial Guinea',
            static::ER => 'Eritrea',
            static::EE => 'Estonia',
            static::ET => 'Ethiopia',
            static::FK => 'Falkland Islands (malvinas)',
            static::FO => 'Faroe Islands',
            static::FJ => 'Fiji',
            static::FI => 'Finland',
            static::FR => 'France',
            static::GF => 'French Guiana',
            static::PF => 'French Polynesia',
            static::TF => 'French Southern Territories',
            static::GA => 'Gabon',
            static::GM => 'Gambia',
            static::GE => 'Georgia',
            static::DE => 'Germany',
            static::GH => 'Ghana',
            static::GI => 'Gibraltar',
            static::GR => 'Greece',
            static::GL => 'Greenland',
            static::GD => 'Grenada',
            static::GP => 'Guadeloupe',
            static::GU => 'Guam',
            static::GT => 'Guatemala',
            static::GY => 'Guyana',
            static::GG => 'Guernsey',
            static::GN => 'Guinea',
            static::GW => 'Guinea-bissau',
            static::HT => 'Haiti',
            static::HM => 'Heard Island And Mcdonald Islands',
            static::VA => 'Holy See (vatican City State)',
            static::HN => 'Honduras',
            static::HK => 'Hong Kong',
            static::HU => 'Hungary',
            static::IS => 'Iceland',
            static::IN => 'India',
            static::ID => 'Indonesia',
            static::IR => 'Iran, Islamic Republic Of',
            static::IQ => 'Iraq',
            static::IE => 'Ireland',
            static::IM => 'Isle of Man',
            static::IL => 'Israel',
            static::IT => 'Italy',
            static::JM => 'Jamaica',
            static::JP => 'Japan',
            static::JE => 'Jersey',
            static::JO => 'Jordan',
            static::KZ => 'Kazakstan',
            static::KE => 'Kenya',
            static::KI => 'Kiribati',
            static::KP => "Korea, Democratic People's Republic Of",
            static::KR => 'Korea, Republic Of',
            static::KW => 'Kuwait',
            static::KG => 'Kyrgyzstan',
            static::LA => "Lao People's Democratic Republic",
            static::LV => 'Latvia',
            static::LB => 'Lebanon',
            static::LS => 'Lesotho',
            static::LR => 'Liberia',
            static::LY => 'Libyan Arab Jamahiriya',
            static::LI => 'Liechtenstein',
            static::LT => 'Lithuania',
            static::LU => 'Luxembourg',
            static::MO => 'Macau',
            static::MK => 'Macedonia, The Former Yugoslav Republic Of',
            static::MG => 'Madagascar',
            static::MW => 'Malawi',
            static::MY => 'Malaysia',
            static::MV => 'Maldives',
            static::ML => 'Mali',
            static::MT => 'Malta',
            static::MH => 'Marshall Islands',
            static::MQ => 'Martinique',
            static::MR => 'Mauritania',
            static::MU => 'Mauritius',
            static::YT => 'Mayotte',
            static::MX => 'Mexico',
            static::FM => 'Micronesia, Federated States Of',
            static::MD => 'Moldova, Republic Of',
            static::MC => 'Monaco',
            static::MN => 'Mongolia',
            static::ME => 'Montenegro',
            static::MS => 'Montserrat',
            static::MA => 'Morocco',
            static::MZ => 'Mozambique',
            static::MM => 'Myanmar',
            static::NA => 'Namibia',
            static::NR => 'Nauru',
            static::NP => 'Nepal',
            static::NL => 'Netherlands',
            static::AN => 'Netherlands Antilles',
            static::NC => 'New Caledonia',
            static::NZ => 'New Zealand',
            static::NI => 'Nicaragua',
            static::NE => 'Niger',
            static::NG => 'Nigeria',
            static::NU => 'Niue',
            static::NF => 'Norfolk Island',
            static::MP => 'Northern Mariana Islands',
            static::NO => 'Norway',
            static::OM => 'Oman',
            static::PK => 'Pakistan',
            static::PW => 'Palau',
            static::PS => 'Palestinian Territory, Occupied',
            static::PA => 'Panama',
            static::PG => 'Papua New Guinea',
            static::PY => 'Paraguay',
            static::PE => 'Peru',
            static::PH => 'Philippines',
            static::PN => 'Pitcairn',
            static::PL => 'Poland',
            static::PT => 'Portugal',
            static::PR => 'Puerto Rico',
            static::QA => 'Qatar',
            static::RE => 'Rè•nion',
            static::RO => 'Romania',
            static::RU => 'Russian Federation',
            static::RW => 'Rwanda',
            static::BL => 'Saint Barthelemy',
            static::SH => 'Saint Helena',
            static::KN => 'Saint Kitts And Nevis',
            static::LC => 'Saint Lucia',
            static::MF => 'Saint Martin',
            static::PM => 'Saint Pierre And Miquelon',
            static::VC => 'Saint Vincent And The Grenadines',
            static::WS => 'Samoa',
            static::SM => 'San Marino',
            static::ST => 'Sao Tome And Principe',
            static::SA => 'Saudi Arabia',
            static::SN => 'Senegal',
            static::SC => 'Seychelles',
            static::SL => 'Sierra Leone',
            static::SG => 'Singapore',
            static::SK => 'Slovakia',
            static::SI => 'Slovenia',
            static::SB => 'Solomon Islands',
            static::SO => 'Somalia',
            static::ZA => 'South Africa',
            static::GS => 'South Georgia And The South Sandwich Islands',
            static::ES => 'Spain',
            static::LK => 'Sri Lanka',
            static::SD => 'Sudan',
            static::SR => 'Suriname',
            static::SJ => 'Svalbard And Jan Mayen',
            static::SZ => 'Swaziland',
            static::SE => 'Sweden',
            static::CH => 'Switzerland',
            static::SY => 'Syrian Arab Republic',
            static::TW => 'Taiwan, Province Of China',
            static::TJ => 'Tajikistan',
            static::TZ => 'Tanzania, United Republic Of',
            static::TH => 'Thailand',
            static::TG => 'Togo',
            static::TK => 'Tokelau',
            static::TO => 'Tonga',
            static::TT => 'Trinidad And Tobago',
            static::TN => 'Tunisia',
            static::TR => 'Turkey',
            static::TM => 'Turkmenistan',
            static::TC => 'Turks And Caicos Islands',
            static::TV => 'Tuvalu',
            static::UG => 'Uganda',
            static::UA => 'Ukraine',
            static::AE => 'United Arab Emirates',
            static::UM => 'United States Minor Outlying Islands',
            static::UY => 'Uruguay',
            static::UZ => 'Uzbekistan',
            static::VU => 'Vanuatu',
            static::VE => 'Venezuela',
            static::VN => 'Vietnam',
            static::VG => 'Virgin Islands, British',
            static::VI => 'Virgin Islands, U.s.',
            static::WF => 'Wallis And Futuna',
            static::EH => 'Western Sahara',
            static::YE => 'Yemen',
            static::YU => 'Yugoslavia',
            static::ZM => 'Zambia',
            static::ZW => 'Zimbabwe',
            default => $this->value
        };
    }
}
