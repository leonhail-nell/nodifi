import { AssetsAndLiabilitiesEmpty } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesEmpty.component';
import { AssetsAndLiabilitiesIndex } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesIndex.component';
import { NavigationBack } from '@/components/common/NavigationBack.component';
import { customerPortalPaths as paths } from '@nodifi/paths/apps/customer-portal.paths';
import {
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAssetsAndLiabilities,
  useNavigation,
  useValidatedParams,
} from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate } from 'react-router';

const AssetsAndLiabilitiesDetails = () => {
  const navigate = useNavigate();
  const { application } = useValidatedParams('application');
  const { onBackNavigation, backNavigationLabel } = useNavigation({
    onNavigate: () => navigate(paths.applications.application.individual.href(application || '')),
    navigateLabel: 'Application',
  });
  const { data: assetsLiabilities } = useAssetsAndLiabilities(application);

  const hasNoAssetsAndLiabilities = useMemo(
    () =>
      assetsLiabilities?.household?.hasNoAssetsOrLiabilities ||
      (assetsLiabilities?.primary?.hasNoAssetsOrLiabilities && !assetsLiabilities?.household),
    [assetsLiabilities]
  );

  const handleClickRow = useCallback(
    (id: string, kindId: string) => {
      navigate(paths.applications.application.individual.assetsAndLiabilities.edit.href(application, id, kindId));
    },
    [application, navigate]
  );

  const handleAddClick = useCallback(() => {
    navigate(paths.applications.application.individual.assetsAndLiabilities.create.href(application));
  }, [application, navigate]);

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack label={backNavigationLabel} onClick={onBackNavigation} />}
          title={'Assets & Liabilities'}
        />
      </PageHeader>

      <PageContent>
        {hasNoAssetsAndLiabilities ? (
          <AssetsAndLiabilitiesEmpty onAddAssetOrLiability={handleAddClick} />
        ) : (
          <AssetsAndLiabilitiesIndex
            assetsAndLiabilities={assetsLiabilities?.household ?? assetsLiabilities?.primary}
            onClickRow={handleClickRow}
            onAddClick={handleAddClick}
          />
        )}
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Next',
          onClick: () => navigate(paths.applications.application.individual.expenses.href(application)),
        }}
      />
    </PageContainer>
  );
};

export default AssetsAndLiabilitiesDetails;
