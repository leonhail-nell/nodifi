import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { Modal } from '../../constants';
import { useArchiveIndividual, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

interface ArchiveIndividualDialogProps {
  individual?: App.Crm.Individuals.Data.Responses.IndividualRowData;
}

export const ArchiveIndividualDialog = ({ individual }: ArchiveIndividualDialogProps) => {
  const [, close, isOpen] = useModal(Modal.ArchiveIndividualDialog);

  const { addNotification } = useNotifications();
  const { mutate } = useArchiveIndividual();

  const handleClickArchive = useCallback(() => {
    if (!individual) {
      console.error('No individual provided');
      return;
    }
    mutate(
      {
        individualId: individual.id,
        isArchived: individual.isArchived,
      },
      {
        onSuccess: () => {
          addNotification({
            title: `${individual.name} ${individual.isArchived ? 'un-archived' : 'archived'} successfully.`,
            severity: 'success',
          });
          close();
        },
        onError: () => {
          addNotification({
            title: `Failed to ${individual.isArchived ? 'un-archived' : 'archived'} ${individual.name}.`,
            severity: 'error',
          });
          close();
        },
      }
    );
  }, [individual, mutate, close, addNotification]);

  return (
    <BaseDialog
      onClose={close}
      open={isOpen}
      title={'Archive Individual?'}
      primaryAction={{
        text: individual?.isArchived ? 'Un-Archive' : 'Archive',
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
          Are you sure you want to {individual?.isArchived ? 'un-archive' : 'archive'} {individual?.name}?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
