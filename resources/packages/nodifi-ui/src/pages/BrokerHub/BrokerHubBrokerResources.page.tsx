import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';
import { ContentExplorer, NavigationBack, PageContainer, PageHeader, PageLoader, PageTitle } from '../../components';
import { LENDER_RESOURCES_FOLDER_ID, LoadingStatus } from '../../constants';
import { useBoxToken } from '../../hooks';

export const BrokerHubBrokerResourcesPage = () => {
  const {
    getBoxToken: { data, status },
  } = useBoxToken({ folderId: LENDER_RESOURCES_FOLDER_ID });
  const [boxToken, setBoxToken] = useState<string | null>(null);
  const navigate = useNavigate();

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
      <PageHeader>
        <NavigationBack label="Broker Hub" buttonProps={{ onClick: () => navigate('/broker-hub') }} />

        <PageTitle title="Broker Resources" />
      </PageHeader>

      <PageLoader isLoading={!boxToken} />
      {boxToken && <ContentExplorer {...boxSettings} />}
    </PageContainer>
  );
};
export default BrokerHubBrokerResourcesPage;
