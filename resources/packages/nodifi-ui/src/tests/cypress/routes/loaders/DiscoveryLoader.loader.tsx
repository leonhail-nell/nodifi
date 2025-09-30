import { Navigate, useMatch, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useRoleTree } from '../../../../hooks';

export const DiscoveryLoader = () => {
  const { application, structure } = useParams();
  const { data, isFetching } = useRoleTree(application, { useErrorBoundary: true });

  const isConsolidatedGroupRoute = useMatch('/v2/applications/:application/discovery/role-tree/consolidated-group/*');

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  if (data?.structures.length === 0) {
    return <Navigate to={'./no-primary-entity'} />;
  }

  if (structure) {
    return <Navigate to={`./role-tree/${structure}`} />;
  }

  if (data?.structures.at(0)?.id && !isConsolidatedGroupRoute) {
    return <Navigate to={`./role-tree/${data.structures.at(0)?.id}`} />;
  }
};
