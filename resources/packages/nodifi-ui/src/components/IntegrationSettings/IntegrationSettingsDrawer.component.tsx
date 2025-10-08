import { zodResolver } from '@hookform/resolvers/zod';
import CloudOffIcon from '@mui/icons-material/CloudOff';
import { Stack, Typography } from '@mui/material';
import { getServerError } from '@nodifi/utils';
import { isEmpty } from 'lodash';
import { useCallback } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { BaseDrawerSizes, Modal } from '../../constants';
import { useDeleteIntegration, useGetIntegration, useModal, useSaveIntegration } from '../../hooks';
import { useNotifications } from '../../providers/NotificationsProvider';
import { IntegrationSettingSchemaType, integrationSettingSchema } from '../../schemas';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { DeleteDialog } from '../common/DeleteDialog.component';
import { PageLoader } from '../common/Page/PageLoader';
import { IntegrationSettings } from './IntegrationSettings.component';

export interface IntegrationSettingsDrawerProps {
  connectorType?: string;
}

export const IntegrationSettingsDrawer = ({ connectorType }: IntegrationSettingsDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.IntegrationSettingsDrawer);
  const [openDeleteDialog, closeDeleteDialog, isDeleteDialogOpen] = useModal(Modal.IntegrationSettingsDeleteDialog);

  const { addNotification } = useNotifications();
  const { data: integration, isLoading, isSuccess } = useGetIntegration(connectorType);
  const { mutate: deleteIntegration, isLoading: isDeletingIntegration } = useDeleteIntegration();
  const { mutate: saveIntegration, isLoading: isSavingIntegration } = useSaveIntegration();

  const methods = useForm<IntegrationSettingSchemaType>({
    resolver: zodResolver(integrationSettingSchema),
    shouldUnregister: true,
    defaultValues: {
      credentials: {},
    },
    ...(isSuccess && {
      values: {
        credentials: integration.fields.reduce(
          (acc: object, field: App.AccountSettings.Integrations.Data.Responses.FieldData) => ({
            ...acc,
            [field.name]: field.value,
          }),
          {}
        ),
      },
    }),
    mode: 'onChange',
  });
  const { handleSubmit, setError } = methods;

  const handleDeleteIntegration = useCallback(() => {
    deleteIntegration(connectorType ?? '', {
      onSuccess: () => {
        close();
        addNotification({
          description: 'Integration successfully deleted.',
          severity: 'success',
        });
      },
      onError: (error: unknown) => {
        setError('credentials.serverError', { type: 'custom', message: getServerError(error) });
      },
    });
  }, [deleteIntegration, addNotification, close, connectorType, setError]);

  const handleSaveIntegration = useCallback(
    (data: IntegrationSettingSchemaType) => {
      saveIntegration(
        {
          connectorType: connectorType ?? '',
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
          onError: (error: unknown) => {
            setError('credentials.serverError', { type: 'custom', message: getServerError(error) });
          },
        }
      );
    },
    [saveIntegration, connectorType, addNotification, close, setError]
  );

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        if (!isEmpty(data.credentials)) {
          handleSaveIntegration(data);
        }
      },
      (errors) => console.warn('Form errors: ', errors)
    )();
  }, [handleSubmit, handleSaveIntegration]);

  const handleDelete = useCallback(() => {
    handleDeleteIntegration();
    closeDeleteDialog();
  }, [handleDeleteIntegration, closeDeleteDialog]);

  return (
    <BaseDrawer
      data-testid={'integration-settings-drawer'}
      open={isOpen}
      title={'Integration Settings'}
      onClose={close}
      primaryAction={{
        text: integration?.isEnabled ? 'Update' : 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
          loading: isSavingIntegration,
          disabled: isDeletingIntegration,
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
        integration?.isEnabled
          ? {
              text: 'Disable Integration',
              onClick: openDeleteDialog,
              buttonProps: {
                variant: 'text',
                color: 'error',
                disabled: isDeletingIntegration || isSavingIntegration,
                startIcon: <CloudOffIcon color={'error'} />,
              },
            }
          : undefined
      }
      size={BaseDrawerSizes.lg}
    >
      {isLoading && <PageLoader isLoading={true} />}

      <FormProvider {...methods}>{integration && <IntegrationSettings integration={integration} />}</FormProvider>

      <DeleteDialog
        open={isDeleteDialogOpen}
        title={'Disable Integration?'}
        isLoading={isDeletingIntegration}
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
