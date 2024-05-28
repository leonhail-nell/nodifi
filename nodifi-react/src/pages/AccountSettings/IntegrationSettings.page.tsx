import { IntegrationSettingsDrawer, IntegrationTable, PageLoader } from '@/components';
import { AccountSettingsTabValue, Modal } from '@/constants';
import {
  useAddConnectors,
  useCurrentUser,
  useDeleteConnectors,
  useGetConnectors,
  useModal,
  useUpdateConnectors,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { IntegrationSettingSchemaType } from '@/schemas';
import { Info } from '@mui/icons-material';
import { Alert, AlertTitle, Stack } from '@mui/material';
import { Dispatch, SetStateAction, useCallback, useEffect, useState } from 'react';
import { useOutletContext } from 'react-router-dom';

export const IntegrationSettingsIndex = () => {
  const [openDrawer] = useModal(Modal.IntegrationSettingsDrawer);
  const notifications = useNotifications();
  const { data: userData } = useCurrentUser();
  const { data, isLoading: loadingConnectors } = useGetConnectors();
  const { mutate: deleteConnectors, isLoading: deletingConnectors } = useDeleteConnectors();
  const { mutate: addConnectors, isLoading: addingConnectors } = useAddConnectors();
  const { mutate: updateConnectors, isLoading: updatingConnectors } = useUpdateConnectors();

  const [setCurrentTab] = useOutletContext<[Dispatch<SetStateAction<string | false>>]>();
  const [connector, setConnector] = useState<App.Data.Integrations.ConnectorType>();

  const handleRowClick = useCallback(
    (data: App.Data.Integrations.ConnectorType) => {
      setConnector(data);
      openDrawer();
    },
    [setConnector, openDrawer]
  );

  const handleDeleteConnectors = useCallback(() => {
    deleteConnectors(
      { connectorId: connector?.id },
      {
        onSuccess: () =>
          notifications.addNotification({
            description: 'Succesfully Deleted!',
            severity: 'success',
          }),
        onError: () => notifications.addNotification({ title: 'Error Deleting connectors', severity: 'error' }),
      }
    );
  }, [deleteConnectors, notifications, connector]);

  const handleAddConnectors = useCallback(
    (data: IntegrationSettingSchemaType) => {
      addConnectors(
        { 'connector-type': connector?.slug, settings: data.credentials, users: [parseInt(userData?.user.id ?? '')] },
        {
          onSuccess: () =>
            notifications.addNotification({
              description: 'Succesfully Added!',
              severity: 'success',
            }),
          onError: () => notifications.addNotification({ title: 'Error Adding connectors', severity: 'error' }),
        }
      );
    },
    [addConnectors, notifications, connector, userData]
  );

  const handleUpdateConnectors = useCallback(
    (data: IntegrationSettingSchemaType) => {
      updateConnectors(
        {
          connectorId: connector?.id,
          data: {
            'connector-type': connector?.slug,
            settings: data.credentials,
            users: [parseInt(userData?.user.id ?? '')],
          },
        },
        {
          onSuccess: () =>
            notifications.addNotification({
              description: 'Succesfully Updated!',
              severity: 'success',
            }),
          onError: () => notifications.addNotification({ title: 'Error Updating connectors', severity: 'error' }),
        }
      );
    },
    [updateConnectors, notifications, connector, userData]
  );

  useEffect(() => {
    setCurrentTab(AccountSettingsTabValue.integrations);
  }, [setCurrentTab]);

  return (
    <Stack spacing={2}>
      <PageLoader isLoading={loadingConnectors || addingConnectors || updatingConnectors || deletingConnectors} />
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
          onDeleteConnector={handleDeleteConnectors}
          onAddConnector={handleAddConnectors}
          onUpdateConnector={handleUpdateConnectors}
        />
      ) : null}
    </Stack>
  );
};
