import { paths } from '@/routes/paths';
import { NodifiEnumKindsAsset, TypeOfNodifiEnumKindsAsset } from '@nodifi/types';
import {
  EditAssetsAndLiabilitiesComponentMapperForm,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  subtitleMap,
  useApplicants,
} from '@nodifi/ui';
import { useIsFetching } from '@tanstack/react-query';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';

const EditAssetsAndLiabilities = () => {
  const { application, asset: assetOrLiability, kind } = useParams();
  const { data: applicants, isFetching: isApplicantsFetching } = useApplicants(application);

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
      <PageHeader mt={8}>
        <NavigationBack
          to={paths.applications.application.individual.assetsAndLiabilities.household.href(application)}
          label={'Assets & Liabilities'}
        />

        <PageTitle title={isAsset ? 'Edit Asset' : 'Edit Liability'} subtitle={subtitleMap(kind)} />
      </PageHeader>

      <PageContent>
        {isAssetWithLiabilityFetching || isApplicantsFetching ? (
          <PageLoader isLoading />
        ) : (
          <EditAssetsAndLiabilitiesComponentMapperForm
            kind={kind}
            applicants={applicants || []}
            backButtonProps={{
              to: paths.applications.application.individual.assetsAndLiabilities.household.href(application),
            }}
          />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default EditAssetsAndLiabilities;
