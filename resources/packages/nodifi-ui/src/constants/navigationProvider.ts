import { NodifiEnumValuesApplicationType, TypeOfNodifiEnumValuesApplicationType } from '@/types/enums';

export const ApplicationTypePathname = (applicationType?: TypeOfNodifiEnumValuesApplicationType | null) => {
  switch (applicationType) {
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
    case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
      return 'commercial-asset';
    case NodifiEnumValuesApplicationType.ConsumerJoint:
    case NodifiEnumValuesApplicationType.ConsumerIndividual:
    case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
    case NodifiEnumValuesApplicationType.CommercialSoleTrader:
    case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
      return 'consumer-asset';
    case NodifiEnumValuesApplicationType.CommercialLending:
      return 'commercial-lending';
    default:
      throw new Error('No pathname defined for application type.');
  }
};
