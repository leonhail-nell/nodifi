import { AssetsAndLiabilitiesEmpty } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesEmpty.component';
import { AssetsAndLiabilitiesIndex } from '@/components/AssetsAndLiabilities/AssetsAndLiabilitiesIndex.component';
import { paths } from '@/routes/paths';
import { NavigationBack, PageContainer, PageContent, PageHeader, PageTitle, useAssetsAndLiabilities } from '@nodifi/ui';
import { useMemo } from 'react';
import { useParams } from 'react-router-dom';

const AssetsAndLiabilitiesDetails = () => {
  const { applicationId } = useParams();
  const { data: assetsLiabilities } = useAssetsAndLiabilities(applicationId);

  const hasNoAssetsAndLiabilities = useMemo(
    () =>
      assetsLiabilities?.household?.hasNoAssetsOrLiabilities ||
      (assetsLiabilities?.primary?.hasNoAssetsOrLiabilities && !assetsLiabilities?.household),
    [assetsLiabilities]
  );

  if (!applicationId) {
    return null;
  }

  return (
    <PageContainer disableGutters={false} size={'lg'} sx={{ paddingTop: 4, height: 'auto' }}>
      <PageHeader marginBottom={4}>
        <NavigationBack to={paths.applications.application.href(applicationId)} label={'Application'} />

        <PageTitle title={'Assets & Liabilities'} />
      </PageHeader>

      <PageContent>
        {hasNoAssetsAndLiabilities ? (
          <AssetsAndLiabilitiesEmpty applicationId={applicationId} />
        ) : (
          <AssetsAndLiabilitiesIndex applicationId={applicationId} assetsAndLiabilities={assetsLiabilities} />
        )}
      </PageContent>
    </PageContainer>
  );
};

export default AssetsAndLiabilitiesDetails;
