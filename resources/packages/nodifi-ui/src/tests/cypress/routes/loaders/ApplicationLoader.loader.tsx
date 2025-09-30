import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useApplication, useApplicationType, usePrimaryScenario } from '../../../../hooks';

export const ApplicationLoader = () => {
  const { application: applicationGuid } = useParams();
  const { isLoading } = useApplication(applicationGuid, { useErrorBoundary: true });
  const { isSuccess: isSuccessPrimaryScenario } = usePrimaryScenario(applicationGuid);
  const { isCommercial } = useApplicationType();

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  if (isCommercial) {
    return <Navigate to={isSuccessPrimaryScenario ? './primary-scenario-details' : './entities'} />;
  }

  return <Navigate to={'./loan-details'} />;
};
