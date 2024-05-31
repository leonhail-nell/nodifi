import { PageLoader } from '@/components';
import { useApplicants } from '@/hooks';
import { Navigate, Outlet, useParams } from 'react-router-dom';

export const PeopleLoader = () => {
  const { application } = useParams();
  const { data, isFetching } = useApplicants(application);

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (data?.[0]?.entity.id) {
    return (
      <>
        <Navigate to={`./${data?.[0]?.entity.id}`} />
        <Outlet />
      </>
    );
  }

  return <Outlet />;
};
