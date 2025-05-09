import { EnumsApplicationsProductType, TypeOfEnumsApplicationsProductType } from '@nodifi/types';
import { CalculatorProductTypes } from '../constants';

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
      return CalculatorProductTypes.commercial;
  }
};
