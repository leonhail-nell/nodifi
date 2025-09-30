import { NodifiEnumKindsPerson } from '@nodifi/types';
import { useParams } from 'react-router-dom';
import { PageLoader } from '../../../../components';
import { useApplicationType, useNode } from '../../../../hooks';
import IndividualBusinessDetails from '../../pages/Applications/Entities/IndividualBusinessDetails.page';
import IndividualCommercialBusinessDetails from '../../pages/Applications/Entities/IndividualCommercialBusinessDetails.page';
import IndividualCommercialPersonDetails from '../../pages/Applications/Entities/IndividualCommercialPersonDetails.page';
import IndividualPersonDetails from '../../pages/Applications/Entities/IndividualPersonDetails.page';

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
