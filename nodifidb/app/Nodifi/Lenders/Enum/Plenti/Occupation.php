<?php

declare(strict_types=1);

namespace App\Nodifi\Lenders\Enum\Plenti;

use App\Models\Application\Income;
use Spatie\Enum\Enum;

/**
 * @method static self accountantFinancialAnalyst()
 * @method static self administrator()
 * @method static self cabinCrew()
 * @method static self ceoChairman()
 * @method static self chef()
 * @method static self clergy()
 * @method static self contractorConsultant()
 * @method static self defenceWorker()
 * @method static self diplomat()
 * @method static self driver()
 * @method static self engineer()
 * @method static self factoryWorker()
 * @method static self governmentOfficial()
 * @method static self housePerson()
 * @method static self journalist()
 * @method static self labourer()
 * @method static self legalProfessional()
 * @method static self manager()
 * @method static self managingDirector()
 * @method static self musicianActor()
 * @method static self nurse()
 * @method static self officeWorker()
 * @method static self pensioner()
 * @method static self pilot()
 * @method static self policeLawEnforcement()
 * @method static self professional()
 * @method static self sales()
 * @method static self scientist()
 * @method static self selfEmployed()
 * @method static self selfFundedRetiree()
 * @method static self serviceWorker()
 * @method static self systemsAnalystProgrammer()
 * @method static self teacherEducator()
 * @method static self teamLeaderSupervisor()
 * @method static self other()
 *
 * @method static bool isAccountantFinancialAnalyst(int|string $value = null)
 * @method static bool isAdministrator(int|string $value = null)
 * @method static bool isCabinCrew(int|string $value = null)
 * @method static bool isCeoChairman(int|string $value = null)
 * @method static bool isChef(int|string $value = null)
 * @method static bool isClergy(int|string $value = null)
 * @method static bool isContractorConsultant(int|string $value = null)
 * @method static bool isDefenceWorker(int|string $value = null)
 * @method static bool isDiplomat(int|string $value = null)
 * @method static bool isDriver(int|string $value = null)
 * @method static bool isEngineer(int|string $value = null)
 * @method static bool isFactoryWorker(int|string $value = null)
 * @method static bool isGovernmentOfficial(int|string $value = null)
 * @method static bool isHousePerson(int|string $value = null)
 * @method static bool isJournalist(int|string $value = null)
 * @method static bool isLabourer(int|string $value = null)
 * @method static bool isLegalProfessional(int|string $value = null)
 * @method static bool isManager(int|string $value = null)
 * @method static bool isManagingDirector(int|string $value = null)
 * @method static bool isMusicianActor(int|string $value = null)
 * @method static bool isNurse(int|string $value = null)
 * @method static bool isOfficeWorker(int|string $value = null)
 * @method static bool isPensioner(int|string $value = null)
 * @method static bool isPilot(int|string $value = null)
 * @method static bool isPoliceLawEnforcement(int|string $value = null)
 * @method static bool isProfessional(int|string $value = null)
 * @method static bool isSales(int|string $value = null)
 * @method static bool isScientist(int|string $value = null)
 * @method static bool isSelfEmployed(int|string $value = null)
 * @method static bool isSelfFundedRetiree(int|string $value = null)
 * @method static bool isServiceWorker(int|string $value = null)
 * @method static bool isSystemsAnalystProgrammer(int|string $value = null)
 * @method static bool isTeacherEducator(int|string $value = null)
 * @method static bool isTeamLeaderSupervisor(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 */
class Occupation extends Enum
{
    public static function fromIncome(?Income $income): Occupation
    {
        return static::tryFrom(data_get($income, 'lender_plenti_occupation')) ?: static::other();
    }

    protected static function values(): array
    {
        return [
            'accountantFinancialAnalyst' => 'AccountantFinancialAnalyst',
            'administrator' => 'Administrator',
            'cabinCrew' => 'CabinCrew',
            'ceoChairman' => 'CeoChairman',
            'chef' => 'Chef',
            'clergy' => 'Clergy',
            'contractorConsultant' => 'ContractorConsultant',
            'defenceWorker' => 'DefenceWorker',
            'diplomat' => 'Diplomat',
            'driver' => 'Driver',
            'engineer' => 'Engineer',
            'factoryWorker' => 'FactoryWorker',
            'governmentOfficial' => 'GovernmentOfficial',
            'housePerson' => 'HousePerson',
            'journalist' => 'Journalist',
            'labourer' => 'Labourer',
            'legalProfessional' => 'LegalProfessional',
            'manager' => 'Manager',
            'managingDirector' => 'ManagingDirector',
            'musicianActor' => 'MusicianActor',
            'nurse' => 'Nurse',
            'officeWorker' => 'OfficeWorker',
            'pensioner' => 'Pensioner',
            'pilot' => 'Pilot',
            'policeLawEnforcement' => 'PoliceLawEnforcement',
            'professional' => 'Professional',
            'sales' => 'Sales',
            'scientist' => 'Scientist',
            'selfEmployed' => 'SelfEmployed',
            'selfFundedRetiree' => 'SelfFundedRetiree',
            'serviceWorker' => 'ServiceWorker',
            'systemsAnalystProgrammer' => 'SystemsAnalystProgrammer',
            'teacherEducator' => 'TeacherEducator',
            'teamLeaderSupervisor' => 'TeamLeaderSupervisor',
            'other' => 'Other',
        ];
    }
}
