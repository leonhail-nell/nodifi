import { NodifiEnumKindsPerson } from '@nodifi/types';
import { Navigate, useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useNode } from '../../../../hooks';
import EditBusinessIncome from '../../pages/CommercialAsset/EditBusinessIncome.page';

export const BusinessIncomeLoader = () => {
  const { application, node: nodeId } = useParams();
  const node = useNode(application, nodeId, { useErrorBoundary: true });

  if (node.isFetching) return <PageLoader isLoading />;

  return node.data?.entity.kind.id === NodifiEnumKindsPerson.Individual ? (
    <Navigate to={`./${node.data.entity.id}`} />
  ) : (
    <EditBusinessIncome />
  );
};
