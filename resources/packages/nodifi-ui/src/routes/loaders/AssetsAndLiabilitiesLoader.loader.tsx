import { PageLoader } from '@/components';
import { useApplicants } from '@/hooks';
import { Navigate, useParams } from 'react-router-dom';

export const AssetsAndLiabilitiesLoader = () => {
  const { application } = useParams();
  const { data: applicants, isFetching, isError } = useApplicants(application);

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  if (isError) {
    throw new Error('Error fetching applicants.');
  }

  if (applicants && applicants.length > 1) {
    return <Navigate to={`./household`} />;
  }

  if (applicants?.at(0)) {
    return <Navigate to={`./${applicants.at(0)?.entity.id}`} />;
  }
};
