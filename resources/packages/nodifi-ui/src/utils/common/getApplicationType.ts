import { ApplicationType } from '@/constants';
import { NodifiEnumValuesApplicationType, TypeOfNodifiEnumValuesApplicationType } from '@/types/enums';

export const getApplicationType = (
  applicationType?: TypeOfNodifiEnumValuesApplicationType | null
): keyof typeof ApplicationType => {
  switch (applicationType) {
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
      return ApplicationType.business;
    default:
      return ApplicationType.individual;
  }
};
