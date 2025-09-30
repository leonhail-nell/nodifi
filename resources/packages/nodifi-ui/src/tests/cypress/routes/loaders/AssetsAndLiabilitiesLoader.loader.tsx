import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useApplicants, useAssetsAndLiabilities } from '../../../../hooks';

export const AssetsAndLiabilitiesLoader = () => {
  const { application } = useParams();
  const { data: applicants, isFetching, isError } = useApplicants(application);
  const { isFetching: isFetchingAssetsAndLiabilities } = useAssetsAndLiabilities(application, {
    useErrorBoundary: true,
  });

  if (isFetching || isFetchingAssetsAndLiabilities) {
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
