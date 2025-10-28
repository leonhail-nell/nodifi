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
} from '@nodifi/ui';
import { useIsFetching } from '@tanstack/react-query';
import { useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const EditAssetsAndLiabilities = () => {
  const navigate = useNavigate();
  const { application, structure, node: nodeId, entity, asset: assetOrLiability, kind } = useParams();
  const { isBusiness } = useApplicationType();

  const backRoutePath = useMemo(() => {
    if (!application) {
      console.error('No application ID found');
      return '';
    }

    return isBusiness
      ? paths.applications.application.business.entities.structure.node.assetsAndLiabilities.href(
          application,
          structure,
          nodeId
        )
      : paths.applications.application.individual.assetsAndLiabilities.household.href(application);
  }, [application, isBusiness, nodeId, structure]);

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

  if (!application || !kind || !assetOrLiability) {
    console.error('Missing application, kind, or asset or liability id');
    return null;
  }
  return (
    <PageContainer size={'lg'} disableGutters={false}>
      <PageHeader>
        <NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />

        <PageTitle title={isAsset ? 'Edit Asset' : 'Edit Liability'} subtitle={subtitleMap(kind)} />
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
