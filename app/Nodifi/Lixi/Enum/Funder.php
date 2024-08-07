<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self adelaideBank()
 * @method static self advantedge()
 * @method static self archFinance()
 * @method static self BCSecurities()
 * @method static self bendigoBank()
 * @method static self brightenHomeLoans()
 * @method static self firstmac()
 * @method static self laTrobe()
 * @method static self loanworks()
 * @method static self MKMGroup()
 * @method static self macquarie()
 * @method static self mortgageEzy()
 * @method static self ORDE()
 * @method static self origin()
 * @method static self pepper()
 * @method static self redZed()
 * @method static self resimac()
 * @method static self sintex()
 * @method static self sourceFunding()
 * @method static self southernCross()
 * @method static self thinkTank()
 * @method static self wellNigh()
 * @method static self wilsonAndCopley()
 * @method static bool isAdelaideBank(int|string $value = null)
 * @method static bool isAdvantedge(int|string $value = null)
 * @method static bool isArchFinance(int|string $value = null)
 * @method static bool isBCSecurities(int|string $value = null)
 * @method static bool isBendigoBank(int|string $value = null)
 * @method static bool isBrightenHomeLoans(int|string $value = null)
 * @method static bool isFirstmac(int|string $value = null)
 * @method static bool isLaTrobe(int|string $value = null)
 * @method static bool isLoanworks(int|string $value = null)
 * @method static bool isMKMGroup(int|string $value = null)
 * @method static bool isMacquarie(int|string $value = null)
 * @method static bool isMortgageEzy(int|string $value = null)
 * @method static bool isORDE(int|string $value = null)
 * @method static bool isOrigin(int|string $value = null)
 * @method static bool isPepper(int|string $value = null)
 * @method static bool isRedZed(int|string $value = null)
 * @method static bool isResimac(int|string $value = null)
 * @method static bool isSintex(int|string $value = null)
 * @method static bool isSourceFunding(int|string $value = null)
 * @method static bool isSouthernCross(int|string $value = null)
 * @method static bool isThinkTank(int|string $value = null)
 * @method static bool isWellNigh(int|string $value = null)
 * @method static bool isWilsonAndCopley(int|string $value = null)
 */
class Funder extends Enum
{
    protected static function values(): array
    {
        return [
            'adelaideBank' => 'Adelaide Bank',
            'advantedge' => 'Advantedge',
            'archFinance' => 'Arch Finance',
            'BCSecurities' => 'BC Securities',
            'bendigoBank' => 'Bendigo Bank',
            'brightenHomeLoans' => 'Brighten Home Loans',
            'firstmac' => 'Firstmac',
            'laTrobe' => 'LaTrobe',
            'loanworks' => 'Loanworks',
            'MKMGroup' => 'MKM Group',
            'macquarie' => 'Macquarie',
            'mortgageEzy' => 'Mortgage Ezy',
            'origin' => 'Origin',
            'pepper' => 'Pepper',
            'redZed' => 'RedZed',
            'resimac' => 'Resimac',
            'sintex' => 'Sintex',
            'sourceFunding' => 'Source Funding',
            'southernCross' => 'Southern Cross',
            'thinkTank' => 'Think Tank',
            'wellNigh' => 'Well Nigh',
            'wilsonAndCopley' => 'Wilson and Copley',
        ];
    }
}
