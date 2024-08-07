<?php

declare(strict_types=1);

namespace App\Nodifi\Lixi\Enum;

use App\Nodifi\Lixi\Enum;

/**
 * @method static self australianBirthCertificate()
 * @method static self australianCitizenshipCertificate()
 * @method static self australianDefenceForceIdentityCard()
 * @method static self australianDriversLicence()
 * @method static self australianPassport()
 * @method static self australianPhotoFirearmsLicence()
 * @method static self australianTaxationOfficeCorrespondence(withTFN)()
 * @method static self australianVisaGrantNotice()
 * @method static self bankStatement()
 * @method static self centrelinkOrSocialSecurityCard()
 * @method static self changeOfNameCertificate()
 * @method static self creditCard()
 * @method static self declarationOfIdentity()
 * @method static self deedPoll()
 * @method static self departmentOfVeteransAffairsCard()
 * @method static self descentCertificate()
 * @method static self divorceOrder()
 * @method static self electoralRollAcknowledgement()
 * @method static self electricityBill()
 * @method static self foreignBirthCertificate()
 * @method static self gasBill()
 * @method static self governmentBenefitsNotice()
 * @method static self healthCareCard()
 * @method static self immiCard()
 * @method static self internationalDriversLicence()
 * @method static self internationalPassport()
 * @method static self internetServiceProviderBill()
 * @method static self landlinePhoneBill()
 * @method static self marriageCertificate()
 * @method static self medicareCard()
 * @method static self motorVehicleRegistrationOrInsurancePapers()
 * @method static self nationalIdentityCard()
 * @method static self other()
 * @method static self pensionCard()
 * @method static self professionalOrTradeAssociationCard()
 * @method static self proofOfAgeCard()
 * @method static self propertyInsurancePapers()
 * @method static self propertyLeaseOrRentalAgreement()
 * @method static self ratesNotice()
 * @method static self stateOrFederalGovernmentEmployeePhotoIdentityCard()
 * @method static self taxAssessment()
 * @method static self tertiaryEducationInstitutionPhotoIdentityCard()
 * @method static self verificationOfIdentityDocument()
 * @method static self visa()
 * @method static self waterUtilityBill()
 * @method static bool isAustralianBirthCertificate(int|string $value = null)
 * @method static bool isAustralianCitizenshipCertificate(int|string $value = null)
 * @method static bool isAustralianDefenceForceIdentityCard(int|string $value = null)
 * @method static bool isAustralianDriversLicence(int|string $value = null)
 * @method static bool isAustralianPassport(int|string $value = null)
 * @method static bool isAustralianPhotoFirearmsLicence(int|string $value = null)
 * @method static bool isAustralianTaxationOfficeCorrespondence(withTFN)(int|string $value = null)
 * @method static bool isAustralianVisaGrantNotice(int|string $value = null)
 * @method static bool isBankStatement(int|string $value = null)
 * @method static bool isCentrelinkOrSocialSecurityCard(int|string $value = null)
 * @method static bool isChangeOfNameCertificate(int|string $value = null)
 * @method static bool isCreditCard(int|string $value = null)
 * @method static bool isDeclarationOfIdentity(int|string $value = null)
 * @method static bool isDeedPoll(int|string $value = null)
 * @method static bool isDepartmentOfVeteransAffairsCard(int|string $value = null)
 * @method static bool isDescentCertificate(int|string $value = null)
 * @method static bool isDivorceOrder(int|string $value = null)
 * @method static bool isElectoralRollAcknowledgement(int|string $value = null)
 * @method static bool isElectricityBill(int|string $value = null)
 * @method static bool isForeignBirthCertificate(int|string $value = null)
 * @method static bool isGasBill(int|string $value = null)
 * @method static bool isGovernmentBenefitsNotice(int|string $value = null)
 * @method static bool isHealthCareCard(int|string $value = null)
 * @method static bool isImmiCard(int|string $value = null)
 * @method static bool isInternationalDriversLicence(int|string $value = null)
 * @method static bool isInternationalPassport(int|string $value = null)
 * @method static bool isInternetServiceProviderBill(int|string $value = null)
 * @method static bool isLandlinePhoneBill(int|string $value = null)
 * @method static bool isMarriageCertificate(int|string $value = null)
 * @method static bool isMedicareCard(int|string $value = null)
 * @method static bool isMotorVehicleRegistrationOrInsurancePapers(int|string $value = null)
 * @method static bool isNationalIdentityCard(int|string $value = null)
 * @method static bool isOther(int|string $value = null)
 * @method static bool isPensionCard(int|string $value = null)
 * @method static bool isProfessionalOrTradeAssociationCard(int|string $value = null)
 * @method static bool isProofOfAgeCard(int|string $value = null)
 * @method static bool isPropertyInsurancePapers(int|string $value = null)
 * @method static bool isPropertyLeaseOrRentalAgreement(int|string $value = null)
 * @method static bool isRatesNotice(int|string $value = null)
 * @method static bool isStateOrFederalGovernmentEmployeePhotoIdentityCard(int|string $value = null)
 * @method static bool isTaxAssessment(int|string $value = null)
 * @method static bool isTertiaryEducationInstitutionPhotoIdentityCard(int|string $value = null)
 * @method static bool isVerificationOfIdentityDocument(int|string $value = null)
 * @method static bool isVisa(int|string $value = null)
 * @method static bool isWaterUtilityBill(int|string $value = null)
 */
class DocumentType extends Enum
{
    protected static function values(): array
    {
        return [
            'australianBirthCertificate' => 'Australian Birth Certificate',
            'australianCitizenshipCertificate' => 'Australian Citizenship Certificate',
            'australianDefenceForceIdentityCard' => 'Australian Defence Force Identity Card',
            'australianDriversLicence' => 'Australian Drivers Licence',
            'australianPassport' => 'Australian Passport',
            'australianPhotoFirearmsLicence' => 'Australian Photo Firearms Licence',
            'australianTaxationOfficeCorrespondence(withTFN)' => 'Australian Taxation Office Correspondence (with TFN)',
            'australianVisaGrantNotice' => 'Australian Visa Grant Notice',
            'bankStatement' => 'Bank Statement',
            'centrelinkOrSocialSecurityCard' => 'Centrelink or Social Security Card',
            'changeOfNameCertificate' => 'Change of Name Certificate',
            'creditCard' => 'Credit Card',
            'declarationOfIdentity' => 'Declaration of Identity',
            'deedPoll' => 'Deed Poll',
            'departmentOfVeteransAffairsCard' => 'Department of Veterans Affairs Card',
            'descentCertificate' => 'Descent Certificate',
            'divorceOrder' => 'Divorce Order',
            'electoralRollAcknowledgement' => 'Electoral Roll Acknowledgement',
            'electricityBill' => 'Electricity Bill',
            'foreignBirthCertificate' => 'Foreign Birth Certificate',
            'gasBill' => 'Gas Bill',
            'governmentBenefitsNotice' => 'Government Benefits Notice',
            'healthCareCard' => 'Health Care Card',
            'immiCard' => 'ImmiCard',
            'internationalDriversLicence' => 'International Drivers Licence',
            'internationalPassport' => 'International Passport',
            'internetServiceProviderBill' => 'Internet Service Provider Bill',
            'landlinePhoneBill' => 'Landline Phone Bill',
            'marriageCertificate' => 'Marriage Certificate',
            'medicareCard' => 'Medicare Card',
            'motorVehicleRegistrationOrInsurancePapers' => 'Motor Vehicle Registration or Insurance Papers',
            'nationalIdentityCard' => 'National Identity Card',
            'other' => 'Other',
            'pensionCard' => 'Pension Card',
            'professionalOrTradeAssociationCard' => 'Professional or Trade Association Card',
            'proofOfAgeCard' => 'Proof of Age Card',
            'propertyInsurancePapers' => 'Property Insurance Papers',
            'propertyLeaseOrRentalAgreement' => 'Property Lease or Rental Agreement',
            'ratesNotice' => 'Rates Notice',
            'stateOrFederalGovernmentEmployeePhotoIdentityCard' => 'State or Federal Government Employee Photo Identity Card',
            'taxAssessment' => 'Tax Assessment',
            'tertiaryEducationInstitutionPhotoIdentityCard' => 'Tertiary Education Institution Photo Identity Card',
            'verificationOfIdentityDocument' => 'Verification of Identity Document',
            'visa' => 'Visa',
            'waterUtilityBill' => 'Water Utility Bill',
        ];
    }
}
