import { PageLoader } from '@/components';
import { useNode } from '@/hooks';
import { RoleTreeEditBusinessDetails, RoleTreeEditPersonDetailsPage } from '@/pages';
import { NodifiEnumKindsPerson } from '@/types/enums';
import { useParams } from 'react-router-dom';

export const RoleTreeEditDetails = () => {
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId, { useErrorBoundary: true });

  if (node.isFetching) return <PageLoader isLoading />;

  return node.data?.entity.kind.id === NodifiEnumKindsPerson.Individual ? (
    <RoleTreeEditPersonDetailsPage />
  ) : (
    <RoleTreeEditBusinessDetails />
  );
};
