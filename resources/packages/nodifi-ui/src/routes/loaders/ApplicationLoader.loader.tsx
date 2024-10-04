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
    case NodifiEnumValuesApplicationType.CommercialSoleTrader:
    case NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage:
      return <Navigate to={'./consumer-asset/people'} />;
    case NodifiEnumValuesApplicationType.CommercialCompany:
    case NodifiEnumValuesApplicationType.CommercialPartnership:
    case NodifiEnumValuesApplicationType.CommercialTrustCompanyTrustee:
    case NodifiEnumValuesApplicationType.CommercialTrustIndividualTrustee:
      return <Navigate to={'./commercial-asset'} />;
    case NodifiEnumValuesApplicationType.ConsumerJoint:
    case NodifiEnumValuesApplicationType.ConsumerIndividual:
    case NodifiEnumValuesApplicationType.ConsumerIndividualNonBorrowingSpouse:
      return <Navigate to={'./consumer-asset'} />;
    case NodifiEnumValuesApplicationType.CommercialLending:
      return <Navigate to={'./commercial-lending/enquiry'} />;
    default:
      throw new Error('Unsupported application type.');
  }
};
