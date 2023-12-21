import { ContentExplorer, PageContainer, PageLoader, PageTitle } from '@/components';
import { LENDER_RESOURCES_FOLDER_ID, LoadingStatus } from '@/constants';
import { useBoxToken } from '@/hooks';
import { useEffect, useState } from 'react';

export const BrokerHubBrokerResourcesPage = () => {
  const {
    getBoxToken: { data, status },
  } = useBoxToken({ folderId: LENDER_RESOURCES_FOLDER_ID });
  const [boxToken, setBoxToken] = useState<string | null>(null);

  useEffect(() => {
    if (status === LoadingStatus.Loading) return;

    if (data) {
      setBoxToken(data.boxToken);
    }
  }, [status, data]);

  const boxSettings = {
    boxFolderId: LENDER_RESOURCES_FOLDER_ID,
    boxToken,
  };

  return (
    <PageContainer>
      <PageTitle title="Broker Resources" />
      <PageLoader isLoading={!boxToken} />
      {boxToken && <ContentExplorer {...boxSettings} />}
    </PageContainer>
  );
};
