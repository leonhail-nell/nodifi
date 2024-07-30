import { IntegrationSettingsDrawer, IntegrationTable, PageLoader } from '@/components';
import { AccountSettingsTabValue, Modal } from '@/constants';
import { useGetConnectors, useModal } from '@/hooks';
import { Info } from '@mui/icons-material';
import { Alert, AlertTitle, Stack } from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect, useState } from 'react';
import { useOutletContext } from 'react-router-dom';

export const IntegrationSettingsIndex = () => {
  const [openDrawer] = useModal(Modal.IntegrationSettingsDrawer);
  const { data, isLoading: loadingConnectors } = useGetConnectors();

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const [connector, setConnector] = useState<App.Data.Integrations.ConnectorType>();

  const handleRowClick = useCallback(
    (data: App.Data.Integrations.ConnectorType) => {
      setConnector(data);
      openDrawer();
    },
    [setConnector, openDrawer]
  );

  useEffect(() => {
    setCurrentTab(AccountSettingsTabValue.integrations);
  }, [setCurrentTab]);

  return (
    <Stack spacing={2}>
      <PageLoader isLoading={loadingConnectors} />
      <Alert severity={'info'} icon={<Info fontSize={'small'} />} sx={{ width: '100%' }}>
        <AlertTitle>
          Integrations require an accreditation / agreement with the lender. Please speak to your Nodifi representative
          to discuss how to obtain accreditation.
        </AlertTitle>
      </Alert>
      <IntegrationTable
        connectorTypes={data?.connectorTypes}
        userConnectors={data?.userConnectors}
        onRowClick={handleRowClick}
      />
      {connector ? (
        <IntegrationSettingsDrawer
          connectorType={connector}
          userConnectors={data?.userConnectors}
          isLender={connector.lenderSlug ? true : false}
        />
      ) : null}
    </Stack>
  );
};
