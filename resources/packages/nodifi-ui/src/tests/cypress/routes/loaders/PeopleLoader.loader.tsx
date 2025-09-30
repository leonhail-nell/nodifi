import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useApplicants } from '../../../../hooks';

export const PeopleLoader = () => {
  const { application } = useParams();
  const { data: applicants, isFetching, isSuccess } = useApplicants(application, { useErrorBoundary: true });

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (isSuccess && applicants.length === 0) {
    return <Navigate to={`./create`} />;
  }

  if (isSuccess && applicants[0]?.entity.id) {
    return <Navigate to={`./${applicants[0]?.entity.id}`} />;
  }
};
