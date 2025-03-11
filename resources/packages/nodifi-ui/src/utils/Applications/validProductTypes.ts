import {
  EnumsApplicationsApplicationFormType,
  EnumsApplicationsProductType,
  TypeOfEnumsApplicationsApplicationFormType,
  TypeOfEnumsApplicationsProductType,
} from '@/types/enums';

export function validProductTypes(
  applicationFormType: TypeOfEnumsApplicationsApplicationFormType,
  isForBusinessPurposes: boolean
): TypeOfEnumsApplicationsProductType[] {
  if (applicationFormType === EnumsApplicationsApplicationFormType.Commercial) {
    return [];
  }

  if (applicationFormType === EnumsApplicationsApplicationFormType.Individual && !isForBusinessPurposes) {
    return [EnumsApplicationsProductType.ConsumerLoan, EnumsApplicationsProductType.PersonalLoan];
  }

  return [
    EnumsApplicationsProductType.ChattelMortgageSSA,
    EnumsApplicationsProductType.RentalOperatingLease,
    EnumsApplicationsProductType.BusinessFunding,
    EnumsApplicationsProductType.InsurancePremiumFunding,
    EnumsApplicationsProductType.LeaseNovatedLease,
  ];
}
