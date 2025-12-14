import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { Modal } from '../../constants';
import { useArchiveOrganisation, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

interface ArchiveOrganisationDialogProps {
  organisation?: App.Crm.Organisations.Data.Responses.OrganisationRowData;
}

export const ArchiveOrganisationDialog = ({ organisation }: ArchiveOrganisationDialogProps) => {
  const [, close, isOpen] = useModal(Modal.ArchiveOrganisationDialog);

  const { addNotification } = useNotifications();
  const { mutate: archiveOrganisation } = useArchiveOrganisation();

  const handleClickArchive = useCallback(() => {
    if (!organisation) {
      return;
    }

    archiveOrganisation(
      {
        organisationId: organisation.id,
        isArchived: organisation.isArchived,
      },
      {
        onSuccess: () => {
          addNotification({
            title: `${organisation.name} ${organisation.isArchived ? 'un-archived' : 'archived'} successfully.`,
            severity: 'success',
          });
          close();
        },
        onError: () => {
          addNotification({
            title: `Failed to ${organisation.isArchived ? 'un-archived' : 'archived'} ${organisation.name}.`,
            severity: 'error',
          });
          close();
        },
      }
    );
  }, [organisation, archiveOrganisation, close, addNotification]);

  return (
    <BaseDialog
      onClose={close}
      open={isOpen}
      title={'Archive Organisation?'}
      primaryAction={{
        text: organisation?.isArchived ? 'Un-Archive' : 'Archive',
        onClick: handleClickArchive,
        buttonProps: {
          variant: 'text',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
    >
      <Stack spacing={2}>
        <Typography>
          Are you sure you want to {organisation?.isArchived ? 'un-archive' : 'archive'} {organisation?.name}?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
