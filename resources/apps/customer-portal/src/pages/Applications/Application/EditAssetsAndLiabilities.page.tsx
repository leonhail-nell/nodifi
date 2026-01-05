import { NavigationBack } from '@/components/common/NavigationBack.component';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import { NodifiEnumKindsAsset, TypeOfNodifiEnumKindsAsset } from '@nodifi/types';
import {
  EditAssetsAndLiabilitiesComponentMapperForm,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  subtitleMap,
  useApplicants,
  useApplicationType,
  useNavigation,
  useValidatedParams,
} from '@nodifi/ui';
import { useIsFetching } from '@tanstack/react-query';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router';

const EditAssetsAndLiabilities = () => {
  const navigate = useNavigate();
  const { application, kind } = useValidatedParams(['application', 'kind']);
  const { structure, node: nodeId, entity } = useParams();
  const { isBusiness, isIndividualForBusiness } = useApplicationType();

  const backRoutePath = useMemo(() => {
    if ((isBusiness || isIndividualForBusiness) && structure && nodeId) {
      return isIndividualForBusiness
        ? paths.applications.application.individual.guarantor.roleTree.structure.node.assetsAndLiabilities.href(
            application,
            structure,
            nodeId
          )
        : paths.applications.application.business.entities.structure.node.assetsAndLiabilities.href(
            application,
            structure,
            nodeId
          );
    }

    return paths.applications.application.individual.assetsAndLiabilities.household.href(application);
  }, [application, isBusiness, isIndividualForBusiness, nodeId, structure]);

  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(backRoutePath),
    navigateLabel: 'Assets & Liabilities',
  });
  const { data: applicants, isFetching: isApplicantsFetching } = useApplicants(application);

  const selectableApplicants = useMemo(() => {
    if (isBusiness && entity) {
      return [];
    }

    return applicants || [];
  }, [applicants, entity, isBusiness]);

  const isAsset = useMemo(
    () => Object.values(NodifiEnumKindsAsset).includes(kind as TypeOfNodifiEnumKindsAsset),
    [kind]
  );

  const isAssetWithLiabilityFetching = Boolean(
    useIsFetching({
      queryKey: ['applications', application, 'forms', 'assets-liabilities'],
    })
  );

  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={isAsset ? 'Edit Asset' : 'Edit Liability'}
          subtitle={subtitleMap(kind)}
        />
      </PageHeader>

      <PageContent>
        {isAssetWithLiabilityFetching || isApplicantsFetching ? (
          <PageLoader isLoading />
        ) : (
          <EditAssetsAndLiabilitiesComponentMapperForm
            kind={kind}
            applicants={selectableApplicants}
            backButtonProps={{
              to: backRoutePath,
            }}
          />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default EditAssetsAndLiabilities;
