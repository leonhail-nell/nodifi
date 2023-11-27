<?php

namespace App\Nodifi\Enum;

use App\Models\Central\Lender;
use Spatie\Enum\Enum;

/**
 * @method static self acl()
 * @method static self afs()
 * @method static self ammf()
 * @method static self finance1()
 * @method static self firstMac()
 * @method static self gedda()
 * @method static self gla()
 * @method static self latitude()
 * @method static self liberty()
 * @method static self macquarie()
 * @method static self money3()
 * @method static self moneyPlace()
 * @method static self nowFinance()
 * @method static self pepper()
 * @method static self plenti()
 * @method static self societyOne()
 * @method static self wisr();
 * @method static bool isAcl(int|string $value = null)
 * @method static bool isAfs(int|string $value = null)
 * @method static bool isAmmf(int|string $value = null)
 * @method static bool isFinance1(int|string $value = null)
 * @method static bool isFirstMac(int|string $value = null)
 * @method static bool isGedda(int|string $value = null)
 * @method static bool isGla(int|string $value = null)
 * @method static bool isLatitude(int|string $value = null)
 * @method static bool isLiberty(int|string $value = null)
 * @method static bool isMacquarie(int|string $value = null)
 * @method static bool isMoney3(int|string $value = null)
 * @method static bool isMoneyPlace(int|string $value = null)
 * @method static bool isNowFinance(int|string $value = null)
 * @method static bool isPepper(int|string $value = null)
 * @method static bool isPlenti(int|string $value = null)
 * @method static bool isSocietyOne(int|string $value = null)
 * @method static bool isWisr(int|string $value = null);
 */
class LenderIdentifier extends Enum
{
    protected static function labels(): array
    {
        return [
            'acl' => 'ACL',
            'afs' => 'AFS',
            'ammf' => 'AMMF',
            'finance1' => 'Finance1',
            'firstMac' => 'First Mac',
            'gedda' => 'Gedda',
            'gla' => 'Gla',
            'latitude' => 'Latitude',
            'liberty' => 'Liberty',
            'macquarie' => 'Macquarie',
            'money3' => 'Money3',
            'moneyPlace' => 'MoneyPlace',
            'nowFinance' => 'NowFinance',
            'pepper' => 'Pepper',
            'plenti' => 'Plenti',
            'societyOne' => 'Society One',
            'wisr' => 'Wisr',
        ];
    }

    public function hemsLender(): ?int
    {
        switch (true) {
            case $this->isLatitude():
                return Lender::LATITUDE;

            case $this->isAcl():
            case $this->isAfs():
            case $this->isAmmf():
            case $this->isFirstMac():
            case $this->isMacquarie():
            case $this->isMoneyPlace():
            case $this->isNowFinance():
                return Lender::MACQUARIE;

            case $this->isPepper():
                return Lender::PEPPER;

            case $this->isPlenti():
                return Lender::PLENTI;

            case $this->isSocietyOne():
            case $this->isWisr():
                return Lender::WISR;

            default:
                return null;
        }
    }

    public function logo(): string
    {
        switch (true) {
            case $this->isAcl():
                $suffix = 'afs';
                break;
            case $this->isAmmf():
                $suffix = 'yamaha';
                break;
            case $this->isMacquarie():
                $suffix = 'macquarie';
                break;
            case $this->isSocietyOne():
                $suffix = 'society-one';
                break;
            case $this->isFirstMac():
                $suffix = 'first-mac';
                break;
            case $this->isNowFinance():
                $suffix = 'now-finance';
                break;
            default:
                $suffix = strtolower($this->value);
                break;
        }

        return "lender-logo-{$suffix}";
    }
}
