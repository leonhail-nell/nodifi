import { HttpStatusCode, isAxiosError } from 'axios';
import { Navigate, useParams } from 'react-router-dom';
import { ReactFlowProvider } from 'reactflow';
import { PageLoader, RoleTree } from '../../../../../components';
import { useEntityStructureRoleTree } from '../../../../../hooks';
import { ApplicationError } from '../../../../../utils';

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

  // Note: ReactFlowProvider needs to be a parent of RoleTree as per: https://reactflow.dev/learn/troubleshooting#001
  return (
    <ReactFlowProvider>
      <RoleTree data={roleTree} />
    </ReactFlowProvider>
  );
};
export default EntityStructure;
