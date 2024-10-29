<?php

declare(strict_types=1);

namespace App\Actions\Documents;

use App\Enums\Documents\BrokerageAndOriginationInvoiceTarget;
use App\Enums\Documents\BrokerageAndOriginationInvoiceType;
use App\Enums\LenderSlug;
use App\Models\Application\Application;

class SuggestTarget
{
    public function __invoke(
        BrokerageAndOriginationInvoiceType $invoiceType,
        LenderSlug $lender,
        Application $application,
    ): BrokerageAndOriginationInvoiceTarget {
        return match ($invoiceType) {
            BrokerageAndOriginationInvoiceType::Brokerage => $this->targetForBrokerageInvoice($lender, $application),
            BrokerageAndOriginationInvoiceType::Origination => $this->targetForOriginationInvoice($lender, $application),
            BrokerageAndOriginationInvoiceType::Rebate => $this->targetForOriginationInvoice($lender, $application),
            default => BrokerageAndOriginationInvoiceTarget::Customer
        };
    }

    private function targetForBrokerageInvoice(LenderSlug $lender, Application $application): BrokerageAndOriginationInvoiceTarget
    {
        switch ($lender) {
            case LenderSlug::Angle:
            case LenderSlug::ANZ:
            case LenderSlug::Money3:
            case LenderSlug::Westpac:
            case LenderSlug::FirstMac:
            case LenderSlug::Metro:
            case LenderSlug::Morris:
            case LenderSlug::Resimac:
            case LenderSlug::Dynamoney:
            case LenderSlug::SelfcoLeasing:
            case LenderSlug::FlexiCommercial:
            case LenderSlug::Capital:
                return BrokerageAndOriginationInvoiceTarget::Lender;

            case LenderSlug::Macquarie:
                return $this->ifCommercialTargetLenderElseTargetCustomer($application);

            default:
                return BrokerageAndOriginationInvoiceTarget::Customer;
        }
    }

    private function targetForOriginationInvoice(LenderSlug $lender, Application $application): BrokerageAndOriginationInvoiceTarget
    {
        switch ($lender) {
            case LenderSlug::Angle:
            case LenderSlug::Westpac:
            case LenderSlug::Metro:
            case LenderSlug::Dynamoney:
            case LenderSlug::Capital:
            case LenderSlug::FirstMac:
                return BrokerageAndOriginationInvoiceTarget::Lender;

            case LenderSlug::Macquarie:
                return $this->ifCommercialTargetLenderElseTargetCustomer($application);

            default:
                return BrokerageAndOriginationInvoiceTarget::Customer;
        }
    }

    private function ifCommercialTargetLenderElseTargetCustomer(Application $application)
    {
        if ($application->isCommercial()) {
            return BrokerageAndOriginationInvoiceTarget::Lender;
        } else {
            return BrokerageAndOriginationInvoiceTarget::Customer;
        }
    }
}
