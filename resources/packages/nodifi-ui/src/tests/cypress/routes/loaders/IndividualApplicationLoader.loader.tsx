import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useApplication, useApplicationType } from '../../../../hooks';

export const IndividualApplicationLoader = () => {
  const { application } = useParams();
  const { isLoading } = useApplication(application);
  const { isIndividualForBusiness } = useApplicationType();

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  if (isIndividualForBusiness) {
    return <Navigate to={'./people'} />;
  }

  return <Navigate to={`./preferences-and-priorities`} />;
};
