import {
  EnumsApplicationsApplicationFormType,
  EnumsApplicationsProductType,
  TypeOfEnumsApplicationsApplicationFormType,
  TypeOfEnumsApplicationsProductType,
} from '@nodifi/types';

export function validProductTypes(
  applicationFormType: TypeOfEnumsApplicationsApplicationFormType,
  isForBusinessPurposes: boolean,
  options?: { commercialInvestmentEnabled?: boolean }
): TypeOfEnumsApplicationsProductType[] {
  if (applicationFormType === EnumsApplicationsApplicationFormType.Commercial) {
    return [];
  }

  if (applicationFormType === EnumsApplicationsApplicationFormType.Individual && !isForBusinessPurposes) {
    return [EnumsApplicationsProductType.ConsumerLoan, EnumsApplicationsProductType.PersonalLoan];
  }

  const types: TypeOfEnumsApplicationsProductType[] = [
    EnumsApplicationsProductType.ChattelMortgageSSA,
    EnumsApplicationsProductType.RentalOperatingLease,
    EnumsApplicationsProductType.BusinessFunding,
    EnumsApplicationsProductType.InsurancePremiumFunding,
    EnumsApplicationsProductType.LeaseNovatedLease,
  ];

  if (options?.commercialInvestmentEnabled) {
    types.push(EnumsApplicationsProductType.InvestmentCommercialProperty);
  }

  return types;
}
