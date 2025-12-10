import { Stack, Typography } from '@mui/material';
import { useCallback } from 'react';
import { Modal } from '../../constants';
import { useModal } from '../../hooks';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

export const ArchiveGroupDialog = ({ group }: { group?: App.Crm.Collections.Data.Responses.CollectionRowData }) => {
  const [, close, isOpen] = useModal(Modal.ArchiveGroupDialog);

  const handleClickArchive = useCallback(() => {
    if (!group) {
      console.error('No group provided');
      return;
    }
    // TODO: implement archive group mutation
  }, [group]);

  return (
    <BaseDialog
      onClose={close}
      open={isOpen}
      title={'Archive Group?'}
      primaryAction={{
        text: group?.isArchived ? 'Un-Archive' : 'Archive',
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
          Are you sure you want to {group?.isArchived ? 'un-archive' : 'archive'} {group?.name}?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
