import { PageLoader } from '@/components';
import { useApplication, useApplicationType } from '@/hooks';
import { Navigate, useParams } from 'react-router-dom';

export const ApplicationLoader = () => {
  const { application: applicationGuid } = useParams();
  const { isLoading } = useApplication(applicationGuid);
  const { isIndividualForBusiness, isIndividualNotForBusiness, isBusiness, isCommercial } = useApplicationType();

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  if (isIndividualForBusiness) {
    return <Navigate to={'./individual/people'} />;
  }

  if (isIndividualNotForBusiness) {
    return <Navigate to={'./individual'} />;
  }

  if (isBusiness) {
    return <Navigate to={'./business'} />;
  }

  if (isCommercial) {
    return <Navigate to={'./commercial-lending/enquiry'} />;
  }

  throw new Error('Unsupported application type.');
};
