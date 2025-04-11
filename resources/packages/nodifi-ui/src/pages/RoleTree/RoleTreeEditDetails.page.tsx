import { PageLoader } from '@/components';
import { useNode } from '@/hooks';
import { RoleTreeEditBusinessDetails, RoleTreeEditPersonDetailsPage } from '@/pages';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import { useParams } from 'react-router-dom';

export const RoleTreeEditDetails = () => {
  const { application, node: nodeId } = useParams();
  const { data: node, isFetching } = useNode(application, nodeId, { useErrorBoundary: true });

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return node?.entity.kind.id === NodifiEnumKindsPerson.Individual ? (
    <RoleTreeEditPersonDetailsPage nextButtonProps={{ to: '../income', label: 'Save' }} />
  ) : (
    <RoleTreeEditBusinessDetails nextButtonProps={{ to: '../financial-data' }} />
  );
};
