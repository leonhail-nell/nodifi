import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useApplicants } from '../../../../hooks';

export const IncomeLoader = () => {
  const { application } = useParams();
  const { data: applicants, isLoading, isSuccess } = useApplicants(application, { useErrorBoundary: true });

  if (isLoading) {
    return <PageLoader isLoading={true} />;
  }

  if (isSuccess && applicants[0]?.entity.id) {
    return <Navigate to={`./${applicants[0]?.entity.id}`} />;
  }
};
