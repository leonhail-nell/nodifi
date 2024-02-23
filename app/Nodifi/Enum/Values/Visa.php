<?php

namespace App\Nodifi\Enum\Values;

use App\Concerns\Enum\MakeWhenFilled;
use App\TypeScriptTransformer\AsConstEnumTransformer;
use Spatie\Enum\Enum;
use Spatie\TypeScriptTransformer\Attributes\TypeScript;
use Spatie\TypeScriptTransformer\Attributes\TypeScriptTransformer;

/**
 * @method static self visa10()
 * @method static self visa20()
 * @method static self visa30()
 * @method static self visa40()
 * @method static self visa41()
 * @method static self visa50()
 * @method static self visa51()
 * @method static self visa100()
 * @method static self visa101()
 * @method static self visa102()
 * @method static self visa103()
 * @method static self visa114()
 * @method static self visa115()
 * @method static self visa116()
 * @method static self visa117()
 * @method static self visa119()
 * @method static self visa120()
 * @method static self visa121()
 * @method static self visa124()
 * @method static self visa132()
 * @method static self visa143()
 * @method static self visa151()
 * @method static self visa155()
 * @method static self visa157()
 * @method static self visa160()
 * @method static self visa165()
 * @method static self visa173()
 * @method static self visa175()
 * @method static self visa176()
 * @method static self visa186()
 * @method static self visa187()
 * @method static self visa188()
 * @method static self visa189()
 * @method static self visa190()
 * @method static self visa200()
 * @method static self visa201()
 * @method static self visa202()
 * @method static self visa203()
 * @method static self visa204()
 * @method static self visa300()
 * @method static self visa309()
 * @method static self visa400()
 * @method static self visa401()
 * @method static self visa402()
 * @method static self visa403()
 * @method static self visa405()
 * @method static self visa406()
 * @method static self visa407()
 * @method static self visa408()
 * @method static self visa410()
 * @method static self visa411()
 * @method static self visa415()
 * @method static self visa416()
 * @method static self visa417()
 * @method static self visa419()
 * @method static self visa420()
 * @method static self visa421()
 * @method static self visa422()
 * @method static self visa423()
 * @method static self visa426()
 * @method static self visa427()
 * @method static self visa428()
 * @method static self visa444()
 * @method static self visa445()
 * @method static self visa456()
 * @method static self visa457()
 * @method static self visa459()
 * @method static self visa461()
 * @method static self visa462()
 * @method static self visa475()
 * @method static self visa476()
 * @method static self visa482()
 * @method static self visa485()
 * @method static self visa487()
 * @method static self visa488()
 * @method static self visa489()
 * @method static self visa491()
 * @method static self visa494()
 * @method static self visa495()
 * @method static self visa496()
 * @method static self visa500()
 * @method static self visa570()
 * @method static self visa571()
 * @method static self visa572()
 * @method static self visa573()
 * @method static self visa574()
 * @method static self visa575()
 * @method static self visa576()
 * @method static self visa580()
 * @method static self visa590()
 * @method static self visa600()
 * @method static self visa601()
 * @method static self visa602()
 * @method static self visa651()
 * @method static self visa675()
 * @method static self visa676()
 * @method static self visa679()
 * @method static self visa685()
 * @method static self visa771()
 * @method static self visa790()
 * @method static self visa801()
 * @method static self visa802()
 * @method static self visa804()
 * @method static self visa820()
 * @method static self visa835()
 * @method static self visa836()
 * @method static self visa837()
 * @method static self visa838()
 * @method static self visa845()
 * @method static self visa846()
 * @method static self visa855()
 * @method static self visa856()
 * @method static self visa857()
 * @method static self visa858()
 * @method static self visa864()
 * @method static self visa866()
 * @method static self visa884()
 * @method static self visa885()
 * @method static self visa886()
 * @method static self visa887()
 * @method static self visa888()
 * @method static self visa890()
 * @method static self visa891()
 * @method static self visa892()
 * @method static self visa893()
 * @method static self visa942()
 * @method static self visa956()
 * @method static self visa976()
 * @method static self visa977()
 * @method static self visa988()
 * @method static bool isVisa10(int|string $value = null)
 * @method static bool isVisa20(int|string $value = null)
 * @method static bool isVisa30(int|string $value = null)
 * @method static bool isVisa40(int|string $value = null)
 * @method static bool isVisa41(int|string $value = null)
 * @method static bool isVisa50(int|string $value = null)
 * @method static bool isVisa51(int|string $value = null)
 * @method static bool isVisa100(int|string $value = null)
 * @method static bool isVisa101(int|string $value = null)
 * @method static bool isVisa102(int|string $value = null)
 * @method static bool isVisa103(int|string $value = null)
 * @method static bool isVisa114(int|string $value = null)
 * @method static bool isVisa115(int|string $value = null)
 * @method static bool isVisa116(int|string $value = null)
 * @method static bool isVisa117(int|string $value = null)
 * @method static bool isVisa119(int|string $value = null)
 * @method static bool isVisa120(int|string $value = null)
 * @method static bool isVisa121(int|string $value = null)
 * @method static bool isVisa124(int|string $value = null)
 * @method static bool isVisa132(int|string $value = null)
 * @method static bool isVisa143(int|string $value = null)
 * @method static bool isVisa151(int|string $value = null)
 * @method static bool isVisa155(int|string $value = null)
 * @method static bool isVisa157(int|string $value = null)
 * @method static bool isVisa160(int|string $value = null)
 * @method static bool isVisa165(int|string $value = null)
 * @method static bool isVisa173(int|string $value = null)
 * @method static bool isVisa175(int|string $value = null)
 * @method static bool isVisa176(int|string $value = null)
 * @method static bool isVisa186(int|string $value = null)
 * @method static bool isVisa187(int|string $value = null)
 * @method static bool isVisa188(int|string $value = null)
 * @method static bool isVisa189(int|string $value = null)
 * @method static bool isVisa190(int|string $value = null)
 * @method static bool isVisa200(int|string $value = null)
 * @method static bool isVisa201(int|string $value = null)
 * @method static bool isVisa202(int|string $value = null)
 * @method static bool isVisa203(int|string $value = null)
 * @method static bool isVisa204(int|string $value = null)
 * @method static bool isVisa300(int|string $value = null)
 * @method static bool isVisa309(int|string $value = null)
 * @method static bool isVisa400(int|string $value = null)
 * @method static bool isVisa401(int|string $value = null)
 * @method static bool isVisa402(int|string $value = null)
 * @method static bool isVisa403(int|string $value = null)
 * @method static bool isVisa405(int|string $value = null)
 * @method static bool isVisa406(int|string $value = null)
 * @method static bool isVisa407(int|string $value = null)
 * @method static bool isVisa408(int|string $value = null)
 * @method static bool isVisa410(int|string $value = null)
 * @method static bool isVisa411(int|string $value = null)
 * @method static bool isVisa415(int|string $value = null)
 * @method static bool isVisa416(int|string $value = null)
 * @method static bool isVisa417(int|string $value = null)
 * @method static bool isVisa419(int|string $value = null)
 * @method static bool isVisa420(int|string $value = null)
 * @method static bool isVisa421(int|string $value = null)
 * @method static bool isVisa422(int|string $value = null)
 * @method static bool isVisa423(int|string $value = null)
 * @method static bool isVisa426(int|string $value = null)
 * @method static bool isVisa427(int|string $value = null)
 * @method static bool isVisa428(int|string $value = null)
 * @method static bool isVisa444(int|string $value = null)
 * @method static bool isVisa445(int|string $value = null)
 * @method static bool isVisa456(int|string $value = null)
 * @method static bool isVisa457(int|string $value = null)
 * @method static bool isVisa459(int|string $value = null)
 * @method static bool isVisa461(int|string $value = null)
 * @method static bool isVisa462(int|string $value = null)
 * @method static bool isVisa475(int|string $value = null)
 * @method static bool isVisa476(int|string $value = null)
 * @method static bool isVisa482(int|string $value = null)
 * @method static bool isVisa485(int|string $value = null)
 * @method static bool isVisa487(int|string $value = null)
 * @method static bool isVisa488(int|string $value = null)
 * @method static bool isVisa489(int|string $value = null)
 * @method static bool isVisa491(int|string $value = null)
 * @method static bool isVisa494(int|string $value = null)
 * @method static bool isVisa495(int|string $value = null)
 * @method static bool isVisa496(int|string $value = null)
 * @method static bool isVisa500(int|string $value = null)
 * @method static bool isVisa570(int|string $value = null)
 * @method static bool isVisa571(int|string $value = null)
 * @method static bool isVisa572(int|string $value = null)
 * @method static bool isVisa573(int|string $value = null)
 * @method static bool isVisa574(int|string $value = null)
 * @method static bool isVisa575(int|string $value = null)
 * @method static bool isVisa576(int|string $value = null)
 * @method static bool isVisa580(int|string $value = null)
 * @method static bool isVisa590(int|string $value = null)
 * @method static bool isVisa600(int|string $value = null)
 * @method static bool isVisa601(int|string $value = null)
 * @method static bool isVisa602(int|string $value = null)
 * @method static bool isVisa651(int|string $value = null)
 * @method static bool isVisa675(int|string $value = null)
 * @method static bool isVisa676(int|string $value = null)
 * @method static bool isVisa679(int|string $value = null)
 * @method static bool isVisa685(int|string $value = null)
 * @method static bool isVisa771(int|string $value = null)
 * @method static bool isVisa790(int|string $value = null)
 * @method static bool isVisa801(int|string $value = null)
 * @method static bool isVisa802(int|string $value = null)
 * @method static bool isVisa804(int|string $value = null)
 * @method static bool isVisa820(int|string $value = null)
 * @method static bool isVisa835(int|string $value = null)
 * @method static bool isVisa836(int|string $value = null)
 * @method static bool isVisa837(int|string $value = null)
 * @method static bool isVisa838(int|string $value = null)
 * @method static bool isVisa845(int|string $value = null)
 * @method static bool isVisa846(int|string $value = null)
 * @method static bool isVisa855(int|string $value = null)
 * @method static bool isVisa856(int|string $value = null)
 * @method static bool isVisa857(int|string $value = null)
 * @method static bool isVisa858(int|string $value = null)
 * @method static bool isVisa864(int|string $value = null)
 * @method static bool isVisa866(int|string $value = null)
 * @method static bool isVisa884(int|string $value = null)
 * @method static bool isVisa885(int|string $value = null)
 * @method static bool isVisa886(int|string $value = null)
 * @method static bool isVisa887(int|string $value = null)
 * @method static bool isVisa888(int|string $value = null)
 * @method static bool isVisa890(int|string $value = null)
 * @method static bool isVisa891(int|string $value = null)
 * @method static bool isVisa892(int|string $value = null)
 * @method static bool isVisa893(int|string $value = null)
 * @method static bool isVisa942(int|string $value = null)
 * @method static bool isVisa956(int|string $value = null)
 * @method static bool isVisa976(int|string $value = null)
 * @method static bool isVisa977(int|string $value = null)
 * @method static bool isVisa988(int|string $value = null)
 */
#[TypeScript]
#[TypeScriptTransformer(AsConstEnumTransformer::class)]
class Visa extends Enum
{
    use MakeWhenFilled;

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'visa10' => '010',
            'visa20' => '020',
            'visa30' => '030',
            'visa40' => '040',
            'visa41' => '041',
            'visa50' => '050',
            'visa51' => '051',
            'visa100' => '100',
            'visa101' => '101',
            'visa102' => '102',
            'visa103' => '103',
            'visa114' => '114',
            'visa115' => '115',
            'visa116' => '116',
            'visa117' => '117',
            'visa119' => '119',
            'visa120' => '120',
            'visa121' => '121',
            'visa124' => '124',
            'visa132' => '132',
            'visa143' => '143',
            'visa151' => '151',
            'visa155' => '155',
            'visa157' => '157',
            'visa160' => '160',
            'visa165' => '165',
            'visa173' => '173',
            'visa175' => '175',
            'visa176' => '176',
            'visa186' => '186',
            'visa187' => '187',
            'visa188' => '188',
            'visa189' => '189',
            'visa190' => '190',
            'visa200' => '200',
            'visa201' => '201',
            'visa202' => '202',
            'visa203' => '203',
            'visa204' => '204',
            'visa300' => '300',
            'visa309' => '309',
            'visa400' => '400',
            'visa401' => '401',
            'visa402' => '402',
            'visa403' => '403',
            'visa405' => '405',
            'visa406' => '406',
            'visa407' => '407',
            'visa408' => '408',
            'visa410' => '410',
            'visa411' => '411',
            'visa415' => '415',
            'visa416' => '416',
            'visa417' => '417',
            'visa419' => '419',
            'visa420' => '420',
            'visa421' => '421',
            'visa422' => '422',
            'visa423' => '423',
            'visa426' => '426',
            'visa427' => '427',
            'visa428' => '428',
            'visa444' => '444',
            'visa445' => '445',
            'visa456' => '456',
            'visa457' => '457',
            'visa459' => '459',
            'visa461' => '461',
            'visa462' => '462',
            'visa475' => '475',
            'visa476' => '476',
            'visa482' => '482',
            'visa485' => '485',
            'visa487' => '487',
            'visa488' => '488',
            'visa489' => '489',
            'visa491' => '491',
            'visa494' => '494',
            'visa495' => '495',
            'visa496' => '496',
            'visa500' => '500',
            'visa570' => '570',
            'visa571' => '571',
            'visa572' => '572',
            'visa573' => '573',
            'visa574' => '574',
            'visa575' => '575',
            'visa576' => '576',
            'visa580' => '580',
            'visa590' => '590',
            'visa600' => '600',
            'visa601' => '601',
            'visa602' => '602',
            'visa651' => '651',
            'visa675' => '675',
            'visa676' => '676',
            'visa679' => '679',
            'visa685' => '685',
            'visa771' => '771',
            'visa790' => '790',
            'visa801' => '801',
            'visa802' => '802',
            'visa804' => '804',
            'visa820' => '820',
            'visa835' => '835',
            'visa836' => '836',
            'visa837' => '837',
            'visa838' => '838',
            'visa845' => '845',
            'visa846' => '846',
            'visa855' => '855',
            'visa856' => '856',
            'visa857' => '857',
            'visa858' => '858',
            'visa864' => '864',
            'visa866' => '866',
            'visa884' => '884',
            'visa885' => '885',
            'visa886' => '886',
            'visa887' => '887',
            'visa888' => '888',
            'visa890' => '890',
            'visa891' => '891',
            'visa892' => '892',
            'visa893' => '893',
            'visa942' => '942',
            'visa956' => '956',
            'visa976' => '976',
            'visa977' => '977',
            'visa988' => '988',
        ];
    }
}
