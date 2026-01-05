import { brokerHub as paths } from '@nodifi/paths/shared/brokerHub.paths';
import {
  ContentExplorer,
  LENDER_RESOURCES_FOLDER_ID,
  LoadingStatus,
  NavigationBack,
  PageContainer,
  PageHeader,
  PageLoader,
  PageTitle,
  useBoxToken,
} from '@nodifi/ui';
import { useEffect, useState } from 'react';
import { useNavigate } from 'react-router';

const BrokerResources = () => {
  const {
    getBoxToken: { data, status },
  } = useBoxToken({ folderId: LENDER_RESOURCES_FOLDER_ID });
  const [boxToken, setBoxToken] = useState<string | null>(null);
  const navigate = useNavigate();

  useEffect(() => {
    if (status === LoadingStatus.Pending) return;

    if (data) {
      setBoxToken(data.boxToken);
    }
  }, [status, data]);

  const boxSettings = {
    boxFolderId: LENDER_RESOURCES_FOLDER_ID,
    boxToken,
  };

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={
            <NavigationBack label="Broker Hub" buttonProps={{ onClick: () => navigate(paths.brokerHub.href()) }} />
          }
          title="Broker Resources"
        />
      </PageHeader>

      <PageLoader isLoading={!boxToken} />
      {boxToken && <ContentExplorer {...boxSettings} />}
    </PageContainer>
  );
};

export default BrokerResources;
