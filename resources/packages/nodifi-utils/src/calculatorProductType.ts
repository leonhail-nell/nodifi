import { EnumsApplicationsProductType, TypeOfEnumsApplicationsProductType } from '@nodifi/types';

const CalculatorProductTypes = {
  consumer: 'consumer',
  commercial: 'commercial',
} as const;

export const calculatorProductType = (productType: TypeOfEnumsApplicationsProductType) => {
  switch (productType) {
    case EnumsApplicationsProductType.ConsumerLoan:
    case EnumsApplicationsProductType.PersonalLoan:
      return CalculatorProductTypes.consumer;
    case EnumsApplicationsProductType.ChattelMortgageSSA:
    case EnumsApplicationsProductType.LeaseNovatedLease:
    case EnumsApplicationsProductType.RentalOperatingLease:
    case EnumsApplicationsProductType.InsurancePremiumFunding:
    case EnumsApplicationsProductType.BusinessFunding:
    case EnumsApplicationsProductType.InvestmentCommercialProperty:
      return CalculatorProductTypes.commercial;
  }
};
