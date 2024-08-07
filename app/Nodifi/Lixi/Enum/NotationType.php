<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self administrativeAdvice()
 * @method static self dealingAffectingTitle()
 * @method static self notationOnPlan()
 * @method static self priorityNotice()
 * @method static self recentActivity()
 * @method static self registrarGeneralNotes()
 * @method static bool isAdministrativeAdvice(int|string $value = null)
 * @method static bool isDealingAffectingTitle(int|string $value = null)
 * @method static bool isNotationOnPlan(int|string $value = null)
 * @method static bool isPriorityNotice(int|string $value = null)
 * @method static bool isRecentActivity(int|string $value = null)
 * @method static bool isRegistrarGeneralNotes(int|string $value = null)
 */
class NotationType extends Enum
{
    protected static function values(): array
    {
        return [
            'administrativeAdvice' => 'Administrative Advice',
            'dealingAffectingTitle' => 'Dealing Affecting Title',
            'notationOnPlan' => 'Notation on Plan',
            'priorityNotice' => 'Priority Notice',
            'recentActivity' => 'Recent Activity',
            'registrarGeneralNotes' => 'Registrar General Notes',
        ];
    }
}
