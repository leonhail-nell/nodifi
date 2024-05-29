import { PageLoader } from '@/components';
import { useApplicants } from '@/hooks';
import { ReactNode } from 'react';
import { Navigate, useParams } from 'react-router-dom';

interface PeopleLoaderProps {
  children: ReactNode;
}

export const PeopleLoader = ({ children }: PeopleLoaderProps) => {
  const { application } = useParams();
  const { data, isFetching } = useApplicants(application);

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (data?.[0]?.entity.id) {
    return (
      <>
        <Navigate to={`./${data?.[0]?.entity.id}`} />
        {children}
      </>
    );
  }

  return children;
};
