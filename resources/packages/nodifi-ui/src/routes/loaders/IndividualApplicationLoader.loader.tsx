import { PageLoader } from '@/components';
import { useApplication, useApplicationType } from '@/hooks';
import { Navigate, useParams } from 'react-router-dom';

export const IndividualApplicationLoader = () => {
  const { application } = useParams();
  const { data: applicationData, isLoading } = useApplication(application);
  const { isIndividualForBusiness } = useApplicationType(applicationData);

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  if (isIndividualForBusiness) {
    return <Navigate to={'./people'} />;
  }

  return <Navigate to={`./preferences-and-priorities`} />;
};
