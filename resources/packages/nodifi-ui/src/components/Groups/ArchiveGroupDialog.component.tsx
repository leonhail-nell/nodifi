import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { Modal } from '../../constants';
import { useArchiveGroup, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

export const ArchiveGroupDialog = ({ group }: { group?: App.Crm.Collections.Data.Responses.CollectionRowData }) => {
  const [, close, isOpen] = useModal(Modal.ArchiveGroupDialog);
  const { addNotification } = useNotifications();
  const { mutate: archivedGroup, isPending } = useArchiveGroup();

  const handleClickArchive = useCallback(() => {
    if (!group) {
      console.error('No group provided');
      return;
    }
    archivedGroup(
      {
        group: group.id,
        isArchived: group.isArchived,
      },
      {
        onSuccess: () => {
          addNotification({
            title: `${group.name} ${group.isArchived ? 'un-archived' : 'archived'} successfully.`,
            severity: 'success',
          });
          close();
        },
        onError: () => {
          addNotification({
            title: `Failed to ${group.isArchived ? 'un-archived' : 'archived'} ${group.name}.`,
            severity: 'error',
          });
          close();
        },
      }
    );
  }, [group, archivedGroup, close, addNotification]);

  return (
    <BaseDialog
      onClose={close}
      open={isOpen}
      title={group?.isArchived ? 'Un-Archive Group?' : 'Archive Group?'}
      primaryAction={{
        text: group?.isArchived ? 'Un-Archive' : 'Archive',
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
          Are you sure you want to {group?.isArchived ? 'un-archive' : 'archive'} {group?.name}?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
