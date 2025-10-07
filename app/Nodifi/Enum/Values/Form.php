<?php

namespace App\Nodifi\Enum\Values;

use App\Enums\LeadSource;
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

    public function toLeadSource(): LeadSource
    {
        return match ($this) {
            self::agilityReferral() => LeadSource::PaidOther,
            self::carBuyers() => LeadSource::PaidFacebook,
            self::creditCheck() => LeadSource::ReferralEmployee,
            self::dealercell() => LeadSource::PaidGoogle,
            self::embr() => LeadSource::Purchased,
            self::leadify() => LeadSource::Purchased,
            self::nodifiCRM() => LeadSource::WebformContact,
            self::nodifiCx() => LeadSource::Purchased,
            self::preApproval() => LeadSource::ReferralWordOfMouth,
            self::priceMyCar() => LeadSource::PaidNodifiCX,
            self::scenario() => LeadSource::RepeatClientEmailCampaign,
            self::startQuote() => LeadSource::ReferralPrivateIntroducer,
            self::tickNFlick() => LeadSource::RepeatClientReactive,
            self::afxCoPilot() => LeadSource::AssetFinanceExchange,
            self::afxTickFlick() => LeadSource::AssetFinanceExchange,
            self::myCrmTickFlick() => LeadSource::AssetFinanceExchange,
            self::myCrmCoPilot() => LeadSource::AssetFinanceExchange,
            self::brokerWebsite() => LeadSource::WebformContact,
            self::introducerPortalTickFlick() => LeadSource::ReferralPrivateIntroducer,
            self::loanOptions() => LeadSource::WebformNodifiCX,
            default => LeadSource::Other,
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
