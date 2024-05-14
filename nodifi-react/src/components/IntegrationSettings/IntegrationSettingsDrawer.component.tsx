import { BaseDrawer, DeleteDialog, IntegrationSettings, IntegrationSettingsProps } from '@/components';
import { Modal } from '@/constants';
import { useModal } from '@/hooks';
import { IntegrationSettingSchemaType, integrationSettingSchema } from '@/schemas';
import { zodResolver } from '@hookform/resolvers/zod';
import CloudOffIcon from '@mui/icons-material/CloudOff';
import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { FormProvider, useForm } from 'react-hook-form';

export interface IntegrationSettingsDrawerProps extends IntegrationSettingsProps {
  userConnectors: App.Data.Integrations.Connector[];
  onSave: (data: IntegrationSettingSchemaType) => void;
  onDelete?: (data: App.Data.Integrations.ConnectorType) => void;
}

export const IntegrationSettingsDrawer = ({
  userConnectors,
  onSave,
  onDelete,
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
        userConnectors.find(
          (connector) =>
            connector.type.slug === rest.connectorType.slug || connector.type.slug === rest.connectorType.lenderSlug
        )
      ),
    [rest.connectorType, userConnectors]
  );

  const handleSave = useCallback(() => {
    handleSubmit(onSave)();
    reset();
  }, [handleSubmit, reset, onSave]);

  return (
    <BaseDrawer
      data-testid={'integration-settings-drawer'}
      open={isOpen}
      title={'Integration Settings'}
      onClose={() => close()}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: () => {
          reset();
          close();
        },
        buttonProps: {
          variant: 'light',
        },
      }}
      tertiaryAction={
        enabled
          ? {
              text: 'Disabled Integration',
              onClick: () => openDeleteDialog(),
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
        <IntegrationSettings connectorType={rest.connectorType} isLender={rest.isLender} enabled={enabled} />
      </FormProvider>
      <DeleteDialog
        open={isDeleteDialogOpen}
        title={'Disable Integration?'}
        primaryActionText={'Delete'}
        onDelete={() => onDelete?.(rest.connectorType)}
        onClose={() => closeDeleteDialog()}
        onCancel={() => closeDeleteDialog()}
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
