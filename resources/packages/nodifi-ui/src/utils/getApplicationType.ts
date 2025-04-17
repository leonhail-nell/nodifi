import { NodifiEnumValuesApplicationType, TypeOfNodifiEnumValuesApplicationType } from '@nodifi/types';
import { ApplicationTypeConst } from '../constants';

export const getApplicationType = (
  applicationType?: TypeOfNodifiEnumValuesApplicationType | null
): keyof typeof ApplicationTypeConst => {
  switch (applicationType) {
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
      return ApplicationTypeConst.business;
    default:
      return ApplicationTypeConst.individual;
  }
};
