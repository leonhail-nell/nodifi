import { PageLoader } from '@/components';
import { useApplication } from '@/hooks';
import { NodifiEnumValuesApplicationType } from '@/types/enums';
import { Navigate, useParams } from 'react-router-dom';

export const ApplicationLoader = () => {
  const { application: guid } = useParams();
  const { data: application, isSuccess } = useApplication(guid, {
    useErrorBoundary: true,
  });

  if (!isSuccess) {
    return <PageLoader isLoading />;
  }

  switch (application?.applicationType) {
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
    case NodifiEnumValuesApplicationType.CommercialSoleTrader:
    case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
      return <Navigate to={'./commercial-asset'} />;
    case NodifiEnumValuesApplicationType.ConsumerJoint:
    case NodifiEnumValuesApplicationType.ConsumerIndividual:
    case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
      return <Navigate to={'./preferences-and-priorities'} />;
    case NodifiEnumValuesApplicationType.CommercialLending:
      return <Navigate to={'./enquiry'} />;
    default:
      throw new Error('Unsupported application type.');
  }
};
