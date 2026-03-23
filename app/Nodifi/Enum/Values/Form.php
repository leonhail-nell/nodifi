<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\Leads\Source;
use App\Enums\ReferralType;
use InvalidArgumentException;

/**
 * @method static self startQuote()
 * @method static self tickNFlick()
 * @method static self scenario()
 * @method static self priceMyCar()
 * @method static self dealercell()
 * @method static self carBuyers()
 * @method static self leadify()
 * @method static self agilityReferral()
 * @method static self nodifiCx()
 * @method static self quickQuote()
 * @method static self nodifiCRM()
 * @method static self embr()
 * @method static self preApproval()
 * @method static self creditCheck()
 * @method static self introducerPortalTickFlick()
 * @method static self afxTickFlick()
 * @method static self afxCoPilot()
 * @method static self myCrmTickFlick()
 * @method static self myCrmHybrid()
 * @method static self myCrmCoPilot()
 * @method static self unbounce()
 * @method static self brokerWebsite()
 * @method static self zapier()
 * @method static self lead()
 * @method static self loanOptions()
 * @method static self leadBridge()
 * @method static bool isIntroducerPortalTickFlick(int|string $value = null)
 * @method static bool isAfxTickFlick(int|string $value = null)
 * @method static bool isAfxCoPilot(int|string $value = null)
 * @method static bool isMyCrmTickFlick(int|string $value = null)
 * @method static bool isMyCrmHybrid(int|string $value = null)
 * @method static bool isMyCrmCoPilot(int|string $value = null)
 * @method static bool isTickNFlick(int|string $value = null)
 * @method static bool isScenario(int|string $value = null)
 * @method static bool isPriceMyCar(int|string $value = null)
 * @method static bool isDealercell(int|string $value = null)
 * @method static bool isCarBuyers(int|string $value = null)
 * @method static bool isLeadify(int|string $value = null)
 * @method static bool isAgilityReferral(int|string $value = null)
 * @method static bool isNodifiCx(int|string $value = null)
 * @method static bool isQuickQuote(int|string $value = null)
 * @method static bool isNodifiCrm(int|string $value = null)
 * @method static bool isEmbr(int|string $value = null)
 * @method static bool isPreApproval(int|string $value = null)
 * @method static bool isCreditCheck(int|string $value = null)
 * @method static bool isUnbounce(int|string $value = null)
 * @method static bool isBrokerWebsite(int|string $value = null)
 * @method static bool isZapier(int|string $value = null)
 * @method static bool isLead(int|string $value = null)
 * @method static bool isLoanOptions(int|string $value = null)
 * @method static bool isLeadBridge(int|string $value = null)
 */
class Form extends Value
{
    public static function fromWebhookName(string $name): self
    {
        return match (strtolower($name)) {
            'leads.gravity-forms-broker-websites' => self::brokerWebsite(),
            'leads.unbounce' => self::unbounce(),
            default => throw new InvalidArgumentException("Unable to parse `{$name}` into a form name"),
        };
    }

    public function toLeadSource(): Source
    {
        return match ($this) {
            self::agilityReferral() => Source::PaidOther,
            self::carBuyers() => Source::PaidFacebook,
            self::creditCheck() => Source::ReferralEmployee,
            self::dealercell() => Source::PaidGoogle,
            self::embr() => Source::Purchased,
            self::leadify() => Source::Purchased,
            self::nodifiCRM() => Source::WebformContact,
            self::nodifiCx() => Source::Purchased,
            self::preApproval() => Source::ReferralWordOfMouth,
            self::priceMyCar() => Source::PaidNodifiCX,
            self::scenario() => Source::RepeatClientEmailCampaign,
            self::startQuote() => Source::ReferralPrivateIntroducer,
            self::tickNFlick() => Source::RepeatClientReactive,
            self::afxCoPilot() => Source::ReferralAssetFinanceExchange,
            self::afxTickFlick() => Source::ReferralAssetFinanceExchange,
            self::myCrmTickFlick() => Source::ReferralAssetFinanceExchange,
            self::myCrmCoPilot() => Source::ReferralAssetFinanceExchange,
            self::brokerWebsite() => Source::WebformContact,
            self::introducerPortalTickFlick() => Source::ReferralPrivateIntroducer,
            self::loanOptions() => Source::WebformNodifiCX,
            self::leadBridge() => Source::PaidLmgaf,
            default => Source::Other,
        };
    }

    public function toReferralType(): ?ReferralType
    {
        return match ($this) {
            self::tickNFlick() => ReferralType::TickFlick,
            self::afxTickFlick() => ReferralType::TickFlick,
            self::introducerPortalTickFlick() => ReferralType::TickFlick,
            default => null
        };
    }
}
