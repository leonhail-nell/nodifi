import { PageLoader } from '@/components';
import { useApplication } from '@/hooks';
import { NodifiEnumValuesApplicationType } from '@/types/enums';
import { Navigate, useParams } from 'react-router-dom';

export const ConsumerAssetLoader = () => {
  const { application } = useParams();
  const { data: applicationData, isLoading } = useApplication(application, { useErrorBoundary: true });

  if (isLoading) {
    return <PageLoader isLoading={true} />;
  }

  if (
    applicationData?.applicationType === NodifiEnumValuesApplicationType.CommercialSoleTrader ||
    applicationData?.applicationType === NodifiEnumValuesApplicationType.CommercialPAYGChattelMortgage
  ) {
    return <Navigate to={'./people'} />;
  }

  return <Navigate to={`./preferences-and-priorities`} />;
};
