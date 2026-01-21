import { Stack, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Modal } from '../../constants';
import { useArchiveIndividual, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

interface ArchiveIndividualDialogProps {
  individual?: App.Crm.Individuals.Data.Responses.IndividualData | App.Crm.Individuals.Data.Responses.IndividualRowData;
}

export const ArchiveIndividualDialog = ({ individual }: ArchiveIndividualDialogProps) => {
  const [, close, isOpen] = useModal(Modal.ArchiveIndividualDialog);

  const { addNotification } = useNotifications();
  const { mutate: archiveIndividual, isPending } = useArchiveIndividual();

  const name = useMemo(
    () => (individual ? ('fullname' in individual ? individual.fullname : individual.name) : ''),
    [individual]
  );

  const handleClickArchive = useCallback(() => {
    if (!individual) {
      console.error('No individual provided');
      return;
    }

    archiveIndividual(
      {
        individualId: individual.id,
        isArchived: individual.isArchived,
      },
      {
        onSuccess: () => {
          addNotification({
            title: `${name} ${individual.isArchived ? 'un-archived' : 'archived'} successfully.`,
            severity: 'success',
          });
          close();
        },
        onError: () => {
          addNotification({
            title: `Failed to ${individual.isArchived ? 'un-archived' : 'archived'} ${name}.`,
            severity: 'error',
          });
          close();
        },
      }
    );
  }, [individual, archiveIndividual, close, addNotification, name]);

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
          loading: isPending,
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
          Are you sure you want to {individual?.isArchived ? 'un-archive' : 'archive'} {name}?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
