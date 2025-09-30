import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useRoleTree } from '../../../../hooks';

export const EntityStructureLoader = () => {
  const { application, structure } = useParams();
  const { data, isFetching } = useRoleTree(application, { useErrorBoundary: true });

  if (isFetching) {
    return <PageLoader isLoading={true} />;
  }

  if (data?.structures.length === 0) {
    return <Navigate to="./add-primary-borrower" />;
  }

  if (structure) {
    return <Navigate to={`./role-tree/${structure}`} />;
  }

  if (data?.structures.at(0)?.id) {
    return <Navigate to={`./role-tree/${data.structures.at(0)?.id}`} />;
  }
};
