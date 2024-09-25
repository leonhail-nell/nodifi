import { PageLoader, RoleTree } from '@/components';
import { useReadOnlyRoleTree } from '@/hooks';
import { useParams } from 'react-router-dom';
import { ReactFlowProvider } from 'reactflow';

export const Entities = () => {
  const { application } = useParams();
  const { data: roleTree, isLoading } = useReadOnlyRoleTree(application, { useErrorBoundary: true });

  if (isLoading) {
    return <PageLoader isLoading />;
  }

  // Note: ReactFlowProvider needs to be a parent of RoleTree as per: https://reactflow.dev/learn/troubleshooting#001
  return (
    <ReactFlowProvider>
      <RoleTree data={roleTree} type={'readOnlyNode'} />;
    </ReactFlowProvider>
  );
};
