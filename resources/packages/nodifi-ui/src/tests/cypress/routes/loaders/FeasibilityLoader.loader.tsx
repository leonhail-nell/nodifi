import { ReactNode } from 'react';
import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useRoleTree } from '../../../../hooks';
import { updateDocumentTitle } from '../../../../utils';

interface FeasibilityLoaderProps {
  children: ReactNode;
}

export const FeasibilityLoader = ({ children }: FeasibilityLoaderProps) => {
  const { application } = useParams();
  const { data, isFetching } = useRoleTree(application);

  updateDocumentTitle('Credit Paper - Feasibility');

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (data?.structures.length === 0) {
    return <Navigate to={'./no-primary-entity'} />;
  }

  return children;
};
