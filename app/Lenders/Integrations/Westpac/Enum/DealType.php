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
            static::CALApproval => 'CAL Approval',
            static::CALApprovalOldPolicy => 'CAL Approval (expired policy)',
            static::CreditApprovalHeld => 'Credit Approval Held',
            static::Drawdown => 'Revolving Limit Drawdown',
            static::DriveXpress => 'DriveXpress',
            static::NovatedLease => 'Novated Lease',
            static::RapidDecisioningMotorVehicle => 'Rapid Decisioning Motor Vehicle',
            static::RapidDecisioningSmallTicket => 'Rapid Decisioning Small Ticket',
            static::ReplacementOldPolicy => 'Replacement (expired policy)',
            static::RolloverOldPolicy => 'Rollover (expired policy)',
            static::StandardApplication => 'Standard Application',
            default => $this->value
        };
    }
}
