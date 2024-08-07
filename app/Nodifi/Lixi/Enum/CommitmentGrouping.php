<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self existingCommitments()
 * @method static self existingAndProposedCommitments()
 * @method static self proposedCommitments()
 * @method static bool isExistingCommitments(int|string $value = null)
 * @method static bool isExistingAndProposedCommitments(int|string $value = null)
 * @method static bool isProposedCommitments(int|string $value = null)
 */
class CommitmentGrouping extends Enum
{
    protected static function values(): array
    {
        return [
            'existingCommitments' => 'Existing Commitments',
            'existingAndProposedCommitments' => 'Existing and Proposed Commitments',
            'proposedCommitments' => 'Proposed Commitments',
        ];
    }
}
