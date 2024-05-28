import { BaseDrawer, DeleteDialog, IntegrationSettings, IntegrationSettingsProps } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { IntegrationSettingSchemaType, integrationSettingSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import CloudOffIcon from '@mui/icons-material/CloudOff';
import { Stack, Typography } from '@mui/material';
import { isEmpty } from 'lodash';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export interface IntegrationSettingsDrawerProps extends IntegrationSettingsProps {
  userConnectors?: App.Data.Integrations.Connector[];
  onAddConnector: (data: IntegrationSettingSchemaType) => void;
  onUpdateConnector: (data: IntegrationSettingSchemaType) => void;
  onDeleteConnector?: () => void;
}

export const IntegrationSettingsDrawer = ({
  userConnectors,
  onAddConnector,
  onUpdateConnector,
  onDeleteConnector,
  ...rest
}: IntegrationSettingsDrawerProps) => {
  const [, close, isOpen] = useModal(Modal.IntegrationSettingsDrawer);
  const [openDeleteDialog, closeDeleteDialog, isDeleteDialogOpen] = useModal(Modal.IntegrationSettingsDeleteDialog);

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
          (connector) =>
            connector.type.slug === rest.connectorType.slug || connector.type.slug === rest.connectorType.lenderSlug
        )
      ),
    [rest.connectorType, userConnectors]
  );

  const handleClose = useCallback(() => {
    close();
    reset();
  }, [close, reset]);

  const handleAdd = useCallback(() => {
    handleSubmit((data) => {
      if (!isEmpty(data.credentials)) {
        onAddConnector(data);
        handleClose();
      }
    })();
  }, [handleSubmit, onAddConnector, handleClose]);

  const handleUpdate = useCallback(() => {
    handleSubmit((data) => {
      if (!isEmpty(data.credentials)) {
        onUpdateConnector(data);
        handleClose();
      }
    })();
  }, [handleSubmit, onUpdateConnector, handleClose]);

  const handleDelete = useCallback(() => {
    onDeleteConnector?.();
    closeDeleteDialog();
    handleClose();
  }, [onDeleteConnector, handleClose, closeDeleteDialog]);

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
                startIcon: <CloudOffIcon color={'error'} />,
              },
            }
          : undefined
      }
      PaperProps={{ sx: { width: 630 } }}
    >
      <FormProvider {...methods}>
        <IntegrationSettings {...rest} enabled={enabled} />
      </FormProvider>
      <DeleteDialog
        open={isDeleteDialogOpen}
        title={'Disable Integration?'}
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
