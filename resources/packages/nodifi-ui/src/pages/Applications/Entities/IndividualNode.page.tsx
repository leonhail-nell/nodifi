import { PageLoader } from '@/components';
import { useNode } from '@/hooks';
import { IndividualBusinessDetails, IndividualPersonDetails } from '@/pages';
import { NodifiEnumKindsPerson } from '@/types/enums';
import { useParams } from 'react-router-dom';

export const IndividualNode = () => {
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId, { useErrorBoundary: true });

  if (node.isFetching || !node.data) return <PageLoader isLoading />;

  return node.data.entity.kind.id === NodifiEnumKindsPerson.Individual ? (
    <IndividualPersonDetails node={node.data} />
  ) : (
    <IndividualBusinessDetails node={node.data} />
  );
};
