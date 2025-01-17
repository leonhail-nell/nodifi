import { PageLoader } from '@/components';
import { useApplication, useApplicationType } from '@/hooks';
import { Navigate, useParams } from 'react-router-dom';

export const ApplicationLoader = () => {
  const { application: applicationGuid } = useParams();
  const { isLoading } = useApplication(applicationGuid);
  const { isCommercial } = useApplicationType();

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  if (isCommercial) {
    return <Navigate to={'./entities'} />;
  }

  return <Navigate to={'./loan-details'} />;
};
