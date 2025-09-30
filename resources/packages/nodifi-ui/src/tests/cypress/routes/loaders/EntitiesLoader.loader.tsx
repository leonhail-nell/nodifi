import { Navigate, Outlet, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useApplication, useRoleTree } from '../../../../hooks';

export const EntitiesLoader = () => {
  const { application, structure } = useParams();
  const { data } = useApplication(application);
  const { data: roleTree, isFetching } = useRoleTree(application, { useErrorBoundary: true });

  if (!data) {
    return null;
  }

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (!structure && roleTree?.structures.at(0)?.id) {
    return <Navigate to={`./${roleTree.structures.at(0)?.id}`} />;
  }

  return <Outlet />;
};
