<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Westpac\Enum;

use App\Concerns\Enum\Labellable;
use App\Contracts\Enum\HasLabel;

enum DealType: string implements HasLabel
{
    use Labellable;

    case CALApproval = 'CALApproval';

    case CALApprovalOldPolicy = 'CALApprovalOldPolicy';

    case CreditApprovalHeld = 'CreditApprovalHeld';

    case Drawdown = 'Drawdown';

    case DriveXpress = 'DriveXpress';

    case NovatedLease = 'NovatedLease';

    case RapidDecisioningMotorVehicle = 'RapidDecisioningMotorVehicle';

    case RapidDecisioningSmallTicket = 'RapidDecisioningSmallTicket';

    case Replacement = 'Replacement';

    case ReplacementOldPolicy = 'ReplacementOldPolicy';

    case Rollover = 'Rollover';

    case RolloverOldPolicy = 'RolloverOldPolicy';

    case StandardApplication = 'StandardApplication';

    public function label(): string
    {
        return match ($this) {
            self::CALApproval => 'CAL Approval',
            self::CALApprovalOldPolicy => 'CAL Approval (expired policy)',
            self::CreditApprovalHeld => 'Credit Approval Held',
            self::Drawdown => 'Revolving Limit Drawdown',
            self::DriveXpress => 'DriveXpress',
            self::NovatedLease => 'Novated Lease',
            self::RapidDecisioningMotorVehicle => 'Rapid Decisioning Motor Vehicle',
            self::RapidDecisioningSmallTicket => 'Rapid Decisioning Small Ticket',
            self::ReplacementOldPolicy => 'Replacement (expired policy)',
            self::RolloverOldPolicy => 'Rollover (expired policy)',
            self::StandardApplication => 'Standard Application',
            default => $this->value
        };
    }
}
