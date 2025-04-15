import { NodifiEnumKindsPerson } from '@nodifi/types';
import { useParams } from 'react-router-dom';
import { PageLoader } from '../../components';
import { useApplicationType, useNode } from '../../hooks';
import {
  IndividualBusinessDetails,
  IndividualCommercialBusinessDetails,
  IndividualCommercialPersonDetails,
  IndividualPersonDetails,
} from '../../pages';

export const IndividualNodeLoader = () => {
  const { application, node: nodeId } = useParams();
  const { isBusiness, isCommercial } = useApplicationType();
  const node = useNode(application, nodeId, { useErrorBoundary: true });

  if (node.isFetching || !node.data) {
    return <PageLoader isLoading />;
  }

  if (node.data.entity.kind.id !== NodifiEnumKindsPerson.Individual && isCommercial) {
    return <IndividualCommercialBusinessDetails node={node.data} />;
  }

  if (node.data.entity.kind.id !== NodifiEnumKindsPerson.Individual && isBusiness) {
    return <IndividualBusinessDetails node={node.data} />;
  }

  if (node.data.entity.kind.id === NodifiEnumKindsPerson.Individual && isCommercial) {
    return <IndividualCommercialPersonDetails node={node.data} />;
  }

  if (node.data.entity.kind.id === NodifiEnumKindsPerson.Individual) {
    return <IndividualPersonDetails node={node.data} />;
  }

  throw new Error('Unsupported node type');
};
