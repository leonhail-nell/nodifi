<?php

namespace App\Nodifi\Lixi\Enum;

use Spatie\Enum\Enum;

/**
 * @method static self australianBirthCertificate()
 * @method static self australianCitizenshipCertificate()
 * @method static self australianDefenceForceIdentityCard()
 * @method static self australianDriversLicence()
 * @method static self australianPassport()
 * @method static self australianPhotoFirearmsLicence()
 * @method static self australianTaxationOfficeCorrespondence(withTFN)()
 * @method static self bankStatement()
 * @method static self centrelinkorSocialSecurityCard()
 * @method static self creditCard()
 * @method static self deedPoll()
 * @method static self departmentofVeteransAffairsCard()
 * @method static self descentCertificate()
 * @method static self electoralRollAcknowledgement()
 * @method static self electricityBill()
 * @method static self foreignBirthCertificate()
 * @method static self gasBill()
 * @method static self governmentBenefitsNotice()
 * @method static self healthCareCard()
 * @method static self immiCard()
 * @method static self internationalPassport()
 * @method static self internetServiceProviderBill()
 * @method static self landlinePhoneBill()
 * @method static self marriageCertificate()
 * @method static self medicareCard()
 * @method static self motorVehicleRegistrationorInsurancePapers()
 * @method static self nationalIdentityCard()
 * @method static self other()
 * @method static self pensionCard()
 * @method static self professionalorTradeAssociationCard()
 * @method static self proofofAgeCard()
 * @method static self propertyInsurancePapers()
 * @method static self propertyLeaseorRentalAgreement()
 * @method static self ratesNotice()
 * @method static self stateorFederalGovernmentEmployeePhotoIdentityCard()
 * @method static self taxAssessment()
 * @method static self tertiaryEducationInstitutionPhotoIdentityCard()
 * @method static self verificationofIdentityDocument()
 * @method static self waterUtilityBill()
 *
 * @method static self isAustralianBirthCertificate(int|string $value = null)
 * @method static self isAustralianCitizenshipCertificate(int|string $value = null)
 * @method static self isAustralianDefenceForceIdentityCard(int|string $value = null)
 * @method static self isAustralianDriversLicence(int|string $value = null)
 * @method static self isAustralianPassport(int|string $value = null)
 * @method static self isAustralianPhotoFirearmsLicence(int|string $value = null)
 * @method static self isAustralianTaxationOfficeCorrespondence(int|string $value = nullwithTFN)()
 * @method static self isBankStatement(int|string $value = null)
 * @method static self isCentrelinkorSocialSecurityCard(int|string $value = null)
 * @method static self isCreditCard(int|string $value = null)
 * @method static self isDeedPoll(int|string $value = null)
 * @method static self isDepartmentofVeteransAffairsCard(int|string $value = null)
 * @method static self isDescentCertificate(int|string $value = null)
 * @method static self isElectoralRollAcknowledgement(int|string $value = null)
 * @method static self isElectricityBill(int|string $value = null)
 * @method static self isForeignBirthCertificate(int|string $value = null)
 * @method static self isGasBill(int|string $value = null)
 * @method static self isGovernmentBenefitsNotice(int|string $value = null)
 * @method static self isHealthCareCard(int|string $value = null)
 * @method static self isImmiCard(int|string $value = null)
 * @method static self isInternationalPassport(int|string $value = null)
 * @method static self isInternetServiceProviderBill(int|string $value = null)
 * @method static self isLandlinePhoneBill(int|string $value = null)
 * @method static self isMarriageCertificate(int|string $value = null)
 * @method static self isMedicareCard(int|string $value = null)
 * @method static self isMotorVehicleRegistrationorInsurancePapers(int|string $value = null)
 * @method static self isNationalIdentityCard(int|string $value = null)
 * @method static self isOther(int|string $value = null)
 * @method static self isPensionCard(int|string $value = null)
 * @method static self isProfessionalorTradeAssociationCard(int|string $value = null)
 * @method static self isProofofAgeCard(int|string $value = null)
 * @method static self isPropertyInsurancePapers(int|string $value = null)
 * @method static self isPropertyLeaseorRentalAgreement(int|string $value = null)
 * @method static self isRatesNotice(int|string $value = null)
 * @method static self isStateorFederalGovernmentEmployeePhotoIdentityCard(int|string $value = null)
 * @method static self isTaxAssessment(int|string $value = null)
 * @method static self isTertiaryEducationInstitutionPhotoIdentityCard(int|string $value = null)
 * @method static self isVerificationofIdentityDocument(int|string $value = null)
 * @method static self isWaterUtilityBill(int|string $value = null)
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
            'bankStatement' => 'Bank Statement',
            'centrelinkorSocialSecurityCard' => 'Centrelink or Social Security Card',
            'creditCard' => 'Credit Card',
            'deedPoll' => 'Deed Poll',
            'departmentofVeteransAffairsCard' => 'Department of Veterans Affairs Card',
            'descentCertificate' => 'Descent Certificate',
            'electoralRollAcknowledgement' => 'Electoral Roll Acknowledgement',
            'electricityBill' => 'Electricity Bill',
            'foreignBirthCertificate' => 'Foreign Birth Certificate',
            'gasBill' => 'Gas Bill',
            'governmentBenefitsNotice' => 'Government Benefits Notice',
            'healthCareCard' => 'Health Care Card',
            'immiCard' => 'ImmiCard',
            'internationalPassport' => 'International Passport',
            'internetServiceProviderBill' => 'Internet Service Provider Bill',
            'landlinePhoneBill' => 'Landline Phone Bill',
            'marriageCertificate' => 'Marriage Certificate',
            'medicareCard' => 'Medicare Card',
            'motorVehicleRegistrationorInsurancePapers' => 'Motor Vehicle Registration or Insurance Papers',
            'nationalIdentityCard' => 'National Identity Card',
            'other' => 'Other',
            'pensionCard' => 'Pension Card',
            'professionalorTradeAssociationCard' => 'Professional or Trade Association Card',
            'proofofAgeCard' => 'Proof of Age Card',
            'propertyInsurancePapers' => 'Property Insurance Papers',
            'propertyLeaseorRentalAgreement' => 'Property Lease or Rental Agreement',
            'ratesNotice' => 'Rates Notice',
            'stateorFederalGovernmentEmployeePhotoIdentityCard' => 'State or Federal Government Employee Photo Identity Card',
            'taxAssessment' => 'Tax Assessment',
            'tertiaryEducationInstitutionPhotoIdentityCard' => 'Tertiary Education Institution Photo Identity Card',
            'verificationofIdentityDocument' => 'Verification of Identity Document',
            'waterUtilityBill' => 'Water Utility Bill',
        ];
    }
}
