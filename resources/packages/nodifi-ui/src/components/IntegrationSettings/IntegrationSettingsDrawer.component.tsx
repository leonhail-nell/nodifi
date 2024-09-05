import { BaseDrawer, DeleteDialog, IntegrationSettings } from '@/components';
import { Modal } from '@/constants';
import { useAddConnectors, useDeleteConnectors, useModal, useUpdateConnectors } from '@/hooks';
import { useNotifications } from '@/providers';
import { IntegrationSettingSchemaType, integrationSettingSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import CloudOffIcon from '@mui/icons-material/CloudOff';
import { Stack, Typography } from '@mui/material';
import { isEmpty } from 'lodash';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export interface IntegrationSettingsDrawerProps {
  integration?: App.AccountSettings.Integrations.Data.Responses.IntegrationData;
}

export const IntegrationSettingsDrawer = ({ integration }: IntegrationSettingsDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.IntegrationSettingsDrawer);
  const [openDeleteDialog, closeDeleteDialog, isDeleteDialogOpen] = useModal(Modal.IntegrationSettingsDeleteDialog);

  const { addNotification } = useNotifications();
  const { mutate: deleteConnector, isLoading: isDeletingConnector } = useDeleteConnectors();
  const { mutate: addConnector, isLoading: isAddingConnector } = useAddConnectors();
  const { mutate: updateConnector, isLoading: isUpdatingConnector } = useUpdateConnectors();

  const methods = useForm<IntegrationSettingSchemaType>({
    resolver: zodResolver(integrationSettingSchema),
    shouldUnregister: true,
    defaultValues: {
      credentials: {},
    },
    mode: 'onChange',
  });
  const { handleSubmit } = methods;

  const handleDeleteConnector = useCallback(() => {
    deleteConnector(
      { connector: integration?.connector?.id },
      {
        onSuccess: () => {
          close();
          addNotification({
            description: 'Integration successfully deleted.',
            severity: 'success',
          });
        },
      }
    );
  }, [deleteConnector, addNotification, integration, close]);

  const handleAddConnector = useCallback(
    (data: IntegrationSettingSchemaType) => {
      addConnector(
        {
          connectorType: integration?.connectorType.slug ?? '',
          settings: data.credentials,
        },
        {
          onSuccess: () => {
            close();
            addNotification({
              description: 'Integration succesfully added.',
              severity: 'success',
            });
          },
        }
      );
    },
    [addConnector, integration, addNotification, close]
  );

  const handleUpdateConnector = useCallback(
    (data: IntegrationSettingSchemaType) => {
      updateConnector(
        {
          connector: integration?.connector?.id,
          data: {
            settings: data.credentials,
          },
        },
        {
          onSuccess: () => {
            close();
            addNotification({
              description: 'Integration successfully updated.',
              severity: 'success',
            });
          },
        }
      );
    },
    [updateConnector, addNotification, integration, close]
  );

  const handleAdd = useCallback(() => {
    handleSubmit((data) => {
      if (!isEmpty(data.credentials)) {
        handleAddConnector(data);
      }
    })();
  }, [handleSubmit, handleAddConnector]);

  const handleUpdate = useCallback(() => {
    handleSubmit((data) => {
      if (!isEmpty(data.credentials)) {
        handleUpdateConnector(data);
      }
    })();
  }, [handleSubmit, handleUpdateConnector]);

  const handleDelete = useCallback(() => {
    handleDeleteConnector();
    closeDeleteDialog();
  }, [handleDeleteConnector, closeDeleteDialog]);

  return (
    <BaseDrawer
      data-testid={'integration-settings-drawer'}
      open={isOpen}
      title={'Integration Settings'}
      onClose={close}
      primaryAction={{
        text: integration?.connector ? 'Update' : 'Save',
        onClick: integration?.connector ? handleUpdate : handleAdd,
        buttonProps: {
          variant: 'contained',
          loading: isAddingConnector || isUpdatingConnector,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'light',
        },
      }}
      tertiaryAction={
        integration?.connector
          ? {
              text: 'Disable Integration',
              onClick: openDeleteDialog,
              buttonProps: {
                variant: 'text',
                color: 'error',
                disabled: isDeletingConnector,
                startIcon: <CloudOffIcon color={'error'} />,
              },
            }
          : undefined
      }
      PaperProps={{ sx: { width: 630 } }}
    >
      <FormProvider {...methods}>{integration && <IntegrationSettings integration={integration} />}</FormProvider>
      <DeleteDialog
        open={isDeleteDialogOpen}
        title={'Disable Integration?'}
        isLoading={isDeletingConnector}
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
