import { AssetsAndLiabilitiesEmpty } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesEmpty.component';
import { AssetsAndLiabilitiesIndex } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesIndex.component';
import { NavigationBack } from '@/components/common/NavigationBack.component';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsPerson } from '@nodifi/types';
import {
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useApplicationType,
  useBusinessAssetsAndLiabilities,
  useNavigation,
  useNode,
  usePersonAssetsAndLiabilities,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router';

const NodeAssetsAndLiabilities = () => {
  const navigate = useNavigate();
  const { isIndividualForBusiness } = useApplicationType();
  const { application, structure, node: nodeId } = useValidatedParams(['application', 'structure', 'node']);
  const { data: node } = useNode(application, nodeId);
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () =>
      navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.node.details.href(
              application,
              structure,
              nodeId
            )
          : paths.applications.application.business.entities.structure.node.details.href(application, structure, nodeId)
      ),
    navigateLabel: isIndividualForBusiness ? 'Guarantor Overview' : 'Entity Overview',
  });

  const isPerson = useMemo(() => node?.entity.parentKind.id === NodifiEnumKindsPerson.Person, [node]);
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
      if (!node?.entity.id) {
        console.error('Missing node entity');
        return;
      }

      navigate(
        isIndividualForBusiness
          ? paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.entity.asset.kind.edit.href(
              application,
              structure,
              nodeId,
              node.entity.id,
              id,
              kindId
            )
          : paths.applications.application.business.entities.structure.node.assetsAndLiabilities.entity.asset.kind.edit.href(
              application,
              structure,
              nodeId,
              node.entity.id,
              id,
              kindId
            )
      );
    },
    [application, isIndividualForBusiness, navigate, node?.entity.id, nodeId, structure]
  );

  const handleAddClick = useCallback(() => {
    if (!node?.entity.id) {
      console.error('Missing node entity');
      return;
    }

    navigate(
      isIndividualForBusiness
        ? paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.entity.create.href(
            application,
            structure,
            nodeId,
            node.entity.id
          )
        : paths.applications.application.business.entities.structure.node.assetsAndLiabilities.entity.create.href(
            application,
            structure,
            nodeId,
            node.entity.id
          )
    );
  }, [application, isIndividualForBusiness, navigate, node?.entity.id, nodeId, structure]);

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Assets & Liabilities'}
        />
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

      {isPerson && (
        <PageActions
          primaryAction={{
            text: 'Next',
            onClick: () =>
              navigate(
                isIndividualForBusiness
                  ? paths.applications.application.individual.guarantor.roleTree.structure.node.expenses.href(
                      application,
                      structure,
                      nodeId
                    )
                  : paths.applications.application.business.entities.structure.node.expenses.href(
                      application,
                      structure,
                      nodeId
                    )
              ),
          }}
        />
      )}
    </PageContainer>
  );
};

export default NodeAssetsAndLiabilities;
