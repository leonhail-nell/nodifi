<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self appointmentOfAnAdministrator()
 * @method static self conductAndCompensationAgreement()
 * @method static self developmentApplication()
 * @method static self enforcementOrderOrInterimEnforcementOrder()
 * @method static self optOutAgreement()
 * @method static self registrarByACaveatee()
 * @method static self registrarByACaveator()
 * @method static self eCTControl()
 * @method static bool isAppointmentOfAnAdministrator(int|string $value = null)
 * @method static bool isConductAndCompensationAgreement(int|string $value = null)
 * @method static bool isDevelopmentApplication(int|string $value = null)
 * @method static bool isEnforcementOrderOrInterimEnforcementOrder(int|string $value = null)
 * @method static bool isOptOutAgreement(int|string $value = null)
 * @method static bool isRegistrarByACaveatee(int|string $value = null)
 * @method static bool isRegistrarByACaveator(int|string $value = null)
 * @method static bool isECTControl(int|string $value = null)
 */
class AdministrativeAdviceType extends Enum
{
    protected static function values(): array
    {
        return [
            'appointmentOfAnAdministrator' => 'Appointment of an Administrator',
            'conductAndCompensationAgreement' => 'Conduct and Compensation Agreement',
            'developmentApplication' => 'Development Application',
            'enforcementOrderOrInterimEnforcementOrder' => 'Enforcement Order or Interim Enforcement Order',
            'optOutAgreement' => 'Opt-Out Agreement',
            'registrarByACaveatee' => 'Registrar by a Caveatee',
            'registrarByACaveator' => 'Registrar by a Caveator',
            'eCTControl' => 'eCT Control',
        ];
    }
}
