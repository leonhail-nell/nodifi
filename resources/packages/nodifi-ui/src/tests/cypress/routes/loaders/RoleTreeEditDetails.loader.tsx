import { NodifiEnumKindsPerson } from '@nodifi/types';
import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useNode } from '../../../../hooks';

export const RoleTreeEditDetailsLoader = () => {
  const { application, node: nodeId } = useParams();
  const { data: node, isFetching } = useNode(application, nodeId, { useErrorBoundary: true });

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  if (node?.entity.kind.id === NodifiEnumKindsPerson.Individual) {
    return <Navigate to={`./person`} />;
  } else {
    return <Navigate to={`./business`} />;
  }
};
export default RoleTreeEditDetailsLoader;
