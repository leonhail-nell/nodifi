import { PageLoader, RoleTree } from '@/components';
import { useEntityStructureRoleTree } from '@/hooks';
import { ApplicationError } from '@/utils';
import { HttpStatusCode, isAxiosError } from 'axios';
import { Navigate, useParams } from 'react-router-dom';
import { ReactFlowProvider } from 'reactflow';

export const EntityStructure = () => {
  const { application } = useParams();
  const { data: roleTree, isLoading, isError, error } = useEntityStructureRoleTree(application);

  if (isError) {
    if (isAxiosError(error) && error.response?.status === HttpStatusCode.NotFound) {
      return <Navigate to="../add-primary-borrower" />;
    }

    throw new ApplicationError('Error fetching role tree');
  }

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  return (
    <ReactFlowProvider>
      <RoleTree data={roleTree} />;
    </ReactFlowProvider>
  );
};
