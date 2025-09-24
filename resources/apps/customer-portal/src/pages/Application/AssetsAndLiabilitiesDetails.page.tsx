import { AssetsAndLiabilitiesEmpty } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesEmpty.component';
import { AssetsAndLiabilitiesIndex } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesIndex.component';
import { paths } from '@/routes/paths';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle, useAssetsAndLiabilities } from '@nodifi/ui';
import { useCallback, useMemo } from 'react';
import { useNavigate, useParams } from 'react-router-dom';

const AssetsAndLiabilitiesDetails = () => {
  const navigate = useNavigate();
  const { application } = useParams();
  const { data: assetsLiabilities } = useAssetsAndLiabilities(application);

  const hasNoAssetsAndLiabilities = useMemo(
    () =>
      assetsLiabilities?.household?.hasNoAssetsOrLiabilities ||
      (assetsLiabilities?.primary?.hasNoAssetsOrLiabilities && !assetsLiabilities?.household),
    [assetsLiabilities]
  );

  const handleClickRow = useCallback(
    (id: string, kindId: string) => {
      if (!application) {
        console.error('Missing application id');
        return;
      }

      navigate(paths.applications.application.individual.assetsAndLiabilities.edit.href(application, id, kindId));
    },
    [application, navigate]
  );

  const handleAddClick = useCallback(() => {
    if (!application) {
      console.error('Missing application id');
      return;
    }

    navigate(paths.applications.application.individual.assetsAndLiabilities.create.href(application));
  }, [application, navigate]);

  if (!application) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'}>
      <PageHeader>
        <NavigationBack to={paths.applications.application.individual.href(application)} label={'Application'} />

        <PageTitle title={'Assets & Liabilities'} />
      </PageHeader>

      <PageContent>
        {hasNoAssetsAndLiabilities ? (
          <AssetsAndLiabilitiesEmpty onAddAssetOrLiabilityClick={handleAddClick} />
        ) : (
          <AssetsAndLiabilitiesIndex
            assetsAndLiabilities={assetsLiabilities?.household ?? assetsLiabilities?.primary}
            onClickRow={handleClickRow}
            onAddClick={handleAddClick}
          />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default AssetsAndLiabilitiesDetails;
