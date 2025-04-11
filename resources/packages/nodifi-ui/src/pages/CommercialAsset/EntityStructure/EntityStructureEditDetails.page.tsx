import { PageLoader } from '@/components';
import { useNode } from '@/hooks';
import { RoleTreeEditBusinessDetails, RoleTreeEditPersonDetailsPage } from '@/pages';
import { ApplicationFormNavigationButtonProps } from '@/types';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import { useParams } from 'react-router-dom';

type EntityStructureEditDetailsProps = {
  nextButtonProps: ApplicationFormNavigationButtonProps;
};

export const EntityStructureEditDetails = ({ nextButtonProps }: EntityStructureEditDetailsProps) => {
  const { application, node: nodeId } = useParams();
  const { data: node, isFetching } = useNode(application, nodeId, { useErrorBoundary: true });

  if (isFetching) {
    return <PageLoader isLoading />;
  }

  return node?.entity.kind.id === NodifiEnumKindsPerson.Individual ? (
    <RoleTreeEditPersonDetailsPage nextButtonProps={nextButtonProps} />
  ) : (
    <RoleTreeEditBusinessDetails nextButtonProps={nextButtonProps} />
  );
};
