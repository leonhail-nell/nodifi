import { PageLoader } from '@/components';
import { useNode } from '@/hooks';
import { NodifiEnumKindsPerson } from '@/types/enums';
import { useParams } from 'react-router-dom';
import { EditBusinessDetails } from './EditBusinessDetails.page';
import { EditPersonDetailsPage } from './EditPersonDetails.page';

export const EditDetails = () => {
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId, { useErrorBoundary: true });

  if (node.isFetching) return <PageLoader isLoading />;

  return node.data?.entity.kind.id === NodifiEnumKindsPerson.Individual ? (
    <EditPersonDetailsPage />
  ) : (
    <EditBusinessDetails />
  );
};
