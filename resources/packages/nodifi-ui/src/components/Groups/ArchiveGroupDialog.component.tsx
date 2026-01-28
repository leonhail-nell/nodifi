import { Stack, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { useCallback, useMemo } from 'react';
import { Modal } from '../../constants';
import { useArchiveGroup, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

export const ArchiveGroupDialog = ({ group }: { group?: App.Crm.Collections.Data.Responses.CollectionRowData }) => {
  const [, close, isOpen] = useModal(Modal.ArchiveGroupDialog);
  const { addNotification } = useNotifications();
  const { mutate: archivedGroup, isPending } = useArchiveGroup();

  const archivedText = useMemo(
    () => t('archiveText', { ns: 'newCrm', context: String(group?.isArchived) }),
    [group?.isArchived]
  );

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
            title: `${group.name} ${archivedText} successfully.`,
            severity: 'success',
          });
          close();
        },
        onError: () => {
          addNotification({
            title: `Failed to ${archivedText} ${group.name}.`,
            severity: 'error',
          });
          close();
        },
      }
    );
  }, [group, archivedGroup, close, addNotification, archivedText]);

  return (
    <BaseDialog
      onClose={close}
      open={isOpen}
      title={`${archivedText} Group?`}
      primaryAction={{
        text: archivedText,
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
          Are you sure you want to {archivedText} {group?.name}?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
