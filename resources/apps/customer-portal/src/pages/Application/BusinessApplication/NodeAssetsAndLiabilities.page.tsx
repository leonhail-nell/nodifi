import { AssetsAndLiabilitiesEmpty } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesEmpty.component';
import { AssetsAndLiabilitiesIndex } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesIndex.component';
import { NavigationBack } from '@/components/common/NavigationBack.component';
import { paths } from '@/routes/paths';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import {
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useBusinessAssetsAndLiabilities,
  useNavigation,
  useNode,
  usePersonAssetsAndLiabilities,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const NodeAssetsAndLiabilities = () => {
  const navigate = useNavigate();
  const { application, structure, node: nodeId } = useParams();
  const { data: node } = useNode(application, nodeId);
  const isPerson = useMemo(() => node?.entity.parentKind.id === NodifiEnumKindsPerson.Person, [node]);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        paths.applications.application.business.entities.structure.node.details.href(
          application || '',
          structure || '',
          nodeId || ''
        )
      ),
    navigateLabel: isPerson ? 'Person Overview' : 'Business Overview',
  });

  const {
    data: personAssetsAndLiabilities,
    isLoading: personAssetsAndLiabilitiesIsLoading,
    isSuccess: personAssetsAndLiabilitiesIsSuccess,
  } = usePersonAssetsAndLiabilities(application, node?.entity.id, isPerson);

  const {
    data: businessAssetsAndLiabilities,
    isLoading: businessAssetsAndLiabilitiesIsLoading,
    isSuccess: businessAssetsAndLiabilitiesIsSuccess,
  } = useBusinessAssetsAndLiabilities(application, node?.entity.id, !isPerson);

  const pageLoading = useMemo(
    () => (isPerson && personAssetsAndLiabilitiesIsLoading) || (!isPerson && businessAssetsAndLiabilitiesIsLoading),
    [isPerson, personAssetsAndLiabilitiesIsLoading, businessAssetsAndLiabilitiesIsLoading]
  );

  const hasNoAssetsAndLiabilities = useMemo(
    () =>
      (isPerson && personAssetsAndLiabilities?.hasNoAssetsOrLiabilities) ||
      (!isPerson && businessAssetsAndLiabilities?.hasNoAssetsOrLiabilities),
    [
      businessAssetsAndLiabilities?.hasNoAssetsOrLiabilities,
      isPerson,
      personAssetsAndLiabilities?.hasNoAssetsOrLiabilities,
    ]
  );

  const handleClickRow = useCallback(
    (id: string, kindId: string) => {
      if (!application || !structure || !nodeId || !node?.entity.id) {
        console.error('Missing application, structure, or node');
        return;
      }

      navigate(
        paths.applications.application.business.entities.structure.node.assetsAndLiabilities.entity.asset.kind.edit.href(
          application,
          structure,
          nodeId,
          node.entity.id,
          id,
          kindId
        )
      );
    },
    [application, navigate, node?.entity.id, nodeId, structure]
  );

  const handleAddClick = useCallback(() => {
    if (!application || !structure || !nodeId || !node?.entity.id) {
      console.error('Missing application, structure, or node');
      return;
    }

    navigate(
      paths.applications.application.business.entities.structure.node.assetsAndLiabilities.entity.create.href(
        application,
        structure,
        nodeId,
        node.entity.id
      )
    );
  }, [application, navigate, node?.entity.id, nodeId, structure]);

  if (!application || !structure || !node || !nodeId) {
    console.error('Missing application, structure, or node');

    return null;
  }

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />

        <PageTitle title={'Assets & Liabilities'} />
      </PageHeader>

      <PageContent flexGrow={1} isLoading={pageLoading}>
        {hasNoAssetsAndLiabilities ? (
          <AssetsAndLiabilitiesEmpty onAddAssetOrLiability={handleAddClick} />
        ) : isPerson && personAssetsAndLiabilitiesIsSuccess ? (
          <AssetsAndLiabilitiesIndex
            assetsAndLiabilities={personAssetsAndLiabilities}
            onAddClick={handleAddClick}
            onClickRow={handleClickRow}
          />
        ) : (
          businessAssetsAndLiabilitiesIsSuccess && (
            <AssetsAndLiabilitiesIndex
              assetsAndLiabilities={businessAssetsAndLiabilities}
              onAddClick={handleAddClick}
              onClickRow={handleClickRow}
            />
          )
        )}
      </PageContent>
    </PageContainer>
  );
};

export default NodeAssetsAndLiabilities;
