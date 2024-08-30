import {
  IntegrationSettingsDrawer,
  IntegrationTable,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
} from '@/components';
import { Modal } from '@/constants';
import { useGetConnectors, useModal } from '@/hooks';
import { Info } from '@mui/icons-material';
import { Alert, AlertTitle } from '@mui/material';
import { useCallback, useState } from 'react';
import { useNavigate } from 'react-router-dom';

export const SystemManagementIntegrationSettingsPage = () => {
  const [openDrawer] = useModal(Modal.IntegrationSettingsDrawer);
  const { data, isLoading: loadingConnectors } = useGetConnectors();
  const navigate = useNavigate();
  const [connector, setConnector] = useState<App.Data.Integrations.ConnectorType>();

  const handleRowClick = useCallback(
    (data: App.Data.Integrations.ConnectorType) => {
      setConnector(data);
      openDrawer();
    },
    [setConnector, openDrawer]
  );

  return (
    <PageContainer size={'lg'}>
      <PageHeader>
        <NavigationBack label="Back" buttonProps={{ onClick: () => navigate(-1) }} />
        <PageTitle title="Integration Settings" />
      </PageHeader>
      <PageContent spacing={2}>
        <PageLoader isLoading={loadingConnectors} />
        <Alert severity={'info'} icon={<Info fontSize={'small'} />} sx={{ width: '100%' }}>
          <AlertTitle>
            Integrations require an accreditation / agreement with the lender. Please speak to your Nodifi
            representative to discuss how to obtain accreditation.
          </AlertTitle>
        </Alert>
        <IntegrationTable
          connectorTypes={data?.connectorTypes}
          userConnectors={data?.userConnectors}
          onRowClick={handleRowClick}
        />
        {connector && (
          <IntegrationSettingsDrawer
            connectorType={connector}
            userConnectors={data?.userConnectors}
            isLender={connector.lenderSlug ? true : false}
          />
        )}
      </PageContent>
    </PageContainer>
  );
};
