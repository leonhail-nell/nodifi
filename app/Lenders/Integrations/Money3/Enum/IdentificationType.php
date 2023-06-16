<?php

declare(strict_types=1);

namespace App\Lenders\Integrations\Money3\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self bankCard()
 * @method static self bankStatement()
 * @method static self birthCertificate()
 * @method static self boatLicence()
 * @method static self citizenshipCertificate()
 * @method static self councilRateNotice()
 * @method static self driversLicence()
 * @method static self employeeIdCardPhoto()
 * @method static self forkLiftLicence()
 * @method static self healthCareOrPensionCard()
 * @method static self internationalDriversLicence()
 * @method static self internationalIdentityCard()
 * @method static self internationalPassport()
 * @method static self keyPassProofOfAgeCard()
 * @method static self kyc()
 * @method static self leaseAgreementCurrent()
 * @method static self marriageCertificate()
 * @method static self medicareCard()
 * @method static self motorBikeLicence()
 * @method static self passport()
 * @method static self privateHealthFund()
 * @method static self registrationPapersCurrent()
 * @method static self rentalReceipts()
 * @method static self securityLicence()
 * @method static self shootingLicence()
 * @method static self studentId()
 * @method static self utilityBillCurrent()
 * @method static self workSafeCard()
 * @method static self workingWithChildrenCheck()
 * @method static bool isBankCard(int|string $value = null)
 * @method static bool isBankStatement(int|string $value = null)
 * @method static bool isBirthCertificate(int|string $value = null)
 * @method static bool isBoatLicence(int|string $value = null)
 * @method static bool isCitizenshipCertificate(int|string $value = null)
 * @method static bool isCouncilRateNotice(int|string $value = null)
 * @method static bool isDriversLicence(int|string $value = null)
 * @method static bool isEmployeeIdCardPhoto(int|string $value = null)
 * @method static bool isForkLiftLicence(int|string $value = null)
 * @method static bool isHealthCareOrPensionCard(int|string $value = null)
 * @method static bool isInternationalDriversLicence(int|string $value = null)
 * @method static bool isInternationalIdentityCard(int|string $value = null)
 * @method static bool isInternationalPassport(int|string $value = null)
 * @method static bool isKeyPassproofOfAgeCard(int|string $value = null)
 * @method static bool isKyc(int|string $value = null)
 * @method static bool isLeaseAgreementCurrent(int|string $value = null)
 * @method static bool isMarriageCertificate(int|string $value = null)
 * @method static bool isMedicareCard(int|string $value = null)
 * @method static bool isMotorBikeLicence(int|string $value = null),
 * @method static bool isPassport(int|string $value = null),
 * @method static bool isPrivateHealthFund(int|string $value = null),
 * @method static bool isRegistrationPapersCurrent(int|string $value = null)
 * @method static bool isRentalReceipts(int|string $value = null)
 * @method static bool isSecurityLicence(int|string $value = null)
 * @method static bool isShootingLicence(int|string $value = null)
 * @method static bool isStudentId(int|string $value = null),
 * @method static bool isUtilityBillCurrent(int|string $value = null)
 * @method static bool isWorkSafeCard(int|string $value = null)
 * @method static bool isWorkingWithChildrenCheck(int|string $value = null)
 */
class IdentificationType extends Enum
{
    /**
     * @return array<string, string>
     */
    protected static function labels(): array
    {
        return static::values();
    }

    /**
     * @return array<string, string>
     */
    protected static function values(): array
    {
        return [
            'bankCard' => 'Bank Card',
            'bankStatement' => 'Bank Statement',
            'birthCertificate' => 'Birth Certificate',
            'boatLicence' => 'Boat Licence',
            'citizenshipCertificate' => 'Citizenship Certificate',
            'councilRateNotice' => 'Council Rate Notice',
            'driversLicence' => 'Drivers Licence',
            'employeeIdCardPhoto' => 'Employee ID Card (photo)',
            'forkLiftLicence' => 'Fork Lift Licence',
            'healthCareOrPensionCard' => 'Health Care or Pension Card',
            'internationalDriversLicence' => 'INTERNATIONAL Drivers Licence',
            'internationalIdentityCard' => 'INTERNATIONAL Identity Card',
            'internationalPassport' => 'INTERNATIONAL Passport',
            'keyPassProofOfAgeCard' => 'Key Pass/Proof of Age Card',
            'kyc' => 'KYC',
            'leaseAgreementCurrent' => 'Lease Agreement (Current)',
            'marriageCertificate' => 'Marriage Certificate',
            'medicareCard' => 'Medicare Card',
            'motorBikeLicence' => 'Motor Bike Licence',
            'passport' => 'Passport',
            'privateHealthFund' => 'Private Health Fund',
            'registrationPapersCurrent' => 'Registration Papers (Current)',
            'rentalReceipts' => 'Rental Receipts',
            'securityLicence' => 'Security Licence',
            'shootingLicence' => 'Shooting Licence',
            'studentId' => 'Student ID',
            'utilityBillCurrent' => 'Utility Bill (Current)',
            'workSafeCard' => 'Work Safe Card',
            'workingWithChildrenCheck' => 'Working with Children Check',
        ];
    }
}
