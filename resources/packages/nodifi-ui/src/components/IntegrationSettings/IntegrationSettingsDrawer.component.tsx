import { BaseDrawer, DeleteDialog, IntegrationSettings, IntegrationSettingsProps } from '@/components';
import { Modal } from '@/constants';
import { useAddConnectors, useCurrentUser, useDeleteConnectors, useModal, useUpdateConnectors } from '@/hooks';
import { useNotifications } from '@/providers';
import { IntegrationSettingSchemaType, integrationSettingSchema } from '@/schemas';
import { IntegrationSettingsErrorRequest } from '@/types';
import { zodResolver } from '@hookform/resolvers/zod';
import CloudOffIcon from '@mui/icons-material/CloudOff';
import { Stack, Typography } from '@mui/material';
import { isArray, isEmpty } from 'lodash';
import { useCallback, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export interface IntegrationSettingsDrawerProps extends IntegrationSettingsProps {
  userConnectors?: App.Data.Integrations.Connector[];
}

export const IntegrationSettingsDrawer = ({
  userConnectors,
  connectorType,
  ...rest
}: IntegrationSettingsDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.IntegrationSettingsDrawer);
  const [openDeleteDialog, closeDeleteDialog, isDeleteDialogOpen] = useModal(Modal.IntegrationSettingsDeleteDialog);

  const { addNotification } = useNotifications();
  const { data: userData } = useCurrentUser();
  const { mutate: deleteConnectors, isLoading: deletingConnectors } = useDeleteConnectors();
  const { mutate: addConnectors, isLoading: addingConnectors } = useAddConnectors();
  const { mutate: updateConnectors, isLoading: updatingConnectors } = useUpdateConnectors();

  const [errorMessage, setErrorMessage] = useState<string>();

  const methods = useForm<IntegrationSettingSchemaType>({
    resolver: zodResolver(integrationSettingSchema),
    defaultValues: {
      credentials: {},
    },
    mode: 'onChange',
  });

  const { handleSubmit, reset } = methods;

  const enabled = useMemo(
    () =>
      Boolean(
        userConnectors?.find(
          (connector) => connector.type.slug === connectorType.slug || connector.type.slug === connectorType.lenderSlug
        )
      ),
    [connectorType, userConnectors]
  );

  const getErrorMessage = useCallback((data: IntegrationSettingsErrorRequest) => {
    const message = data.response.data?.message;

    if (isEmpty(message)) {
      return 'Something went wrong!';
    }

    return isArray(message) ? message[0] : message;
  }, []);

  const handleClose = useCallback(() => {
    close();
    setErrorMessage(undefined);
    reset();
  }, [close, reset, setErrorMessage]);

  const onDeleteConnector = useCallback(() => {
    deleteConnectors(
      { connectorId: connectorType?.id },
      {
        onSuccess: () => {
          handleClose();
          addNotification({
            description: 'Succesfully Deleted!',
            severity: 'success',
          });
        },
        onError: (error) => {
          const message = getErrorMessage(error as IntegrationSettingsErrorRequest);
          setErrorMessage(message);
          addNotification({
            title: message,
            severity: 'error',
          });
        },
      }
    );
  }, [deleteConnectors, addNotification, connectorType, handleClose, getErrorMessage]);

  const onAddConnector = useCallback(
    (data: IntegrationSettingSchemaType) => {
      addConnectors(
        { 'connector-type': connectorType?.slug, settings: data.credentials, users: [userData?.user.id ?? ''] },
        {
          onSuccess: () => {
            handleClose();
            addNotification({
              description: 'Succesfully Added!',
              severity: 'success',
            });
          },
          onError: (error) => {
            const message = getErrorMessage(error as IntegrationSettingsErrorRequest);
            setErrorMessage(message);
            addNotification({
              title: message,
              severity: 'error',
            });
          },
        }
      );
    },
    [addConnectors, addNotification, connectorType, userData, handleClose, setErrorMessage, getErrorMessage]
  );

  const onUpdateConnector = useCallback(
    (data: IntegrationSettingSchemaType) => {
      updateConnectors(
        {
          connectorId: connectorType?.id,
          data: {
            'connector-type': connectorType?.slug,
            settings: data.credentials,
            users: [parseInt(userData?.user.id ?? '')],
          },
        },
        {
          onSuccess: () => {
            handleClose();
            addNotification({
              description: 'Succesfully Updated!',
              severity: 'success',
            });
          },
          onError: (error) => {
            const message = getErrorMessage(error as IntegrationSettingsErrorRequest);
            setErrorMessage(message);
            addNotification({
              title: message,
              severity: 'error',
            });
          },
        }
      );
    },
    [updateConnectors, addNotification, connectorType, userData, handleClose, getErrorMessage]
  );

  const handleAdd = useCallback(() => {
    handleSubmit((data) => {
      if (!isEmpty(data.credentials)) {
        onAddConnector(data);
      }
    })();
  }, [handleSubmit, onAddConnector]);

  const handleUpdate = useCallback(() => {
    handleSubmit((data) => {
      if (!isEmpty(data.credentials)) {
        onUpdateConnector(data);
      }
    })();
  }, [handleSubmit, onUpdateConnector]);

  const handleDelete = useCallback(() => {
    onDeleteConnector?.();
    closeDeleteDialog();
  }, [onDeleteConnector, closeDeleteDialog]);

  return (
    <BaseDrawer
      data-testid={'integration-settings-drawer'}
      open={isOpen}
      title={'Integration Settings'}
      onClose={handleClose}
      primaryAction={{
        text: enabled ? 'Update' : 'Save',
        onClick: enabled ? handleUpdate : handleAdd,
        buttonProps: {
          variant: 'contained',
          loading: addingConnectors || updatingConnectors,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      tertiaryAction={
        enabled
          ? {
              text: 'Disabled Integration',
              onClick: openDeleteDialog,
              buttonProps: {
                variant: 'text',
                color: 'error',
                disabled: deletingConnectors,
                startIcon: <CloudOffIcon color={'error'} />,
              },
            }
          : undefined
      }
      PaperProps={{ sx: { width: 630 } }}
    >
      <FormProvider {...methods}>
        <IntegrationSettings connectorType={connectorType} {...rest} enabled={enabled} errorMessage={errorMessage} />
      </FormProvider>
      <DeleteDialog
        open={isDeleteDialogOpen}
        title={'Disable Integration?'}
        isLoading={deletingConnectors}
        primaryActionText={'Delete'}
        onDelete={handleDelete}
        onClose={closeDeleteDialog}
        onCancel={closeDeleteDialog}
      >
        <Stack spacing={2}>
          <Typography>Are you sure you want to disable this integration?</Typography>
          <Typography>
            Your credentials will be deleted and will need to be re-added to re-enable this integration.
          </Typography>
        </Stack>
      </DeleteDialog>
    </BaseDrawer>
  );
};
