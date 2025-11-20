import { Stack, Typography } from '@mui/material';
import { BaseDialog } from '../../components';
import { Modal } from '../../constants';
import { useModal } from '../../hooks';

interface ArchiveIndividualDialogProps {
  isArchive?: boolean;
  name?: string;
}

export const ArchiveIndividualDialog = ({ isArchive = false, name }: ArchiveIndividualDialogProps) => {
  const [, close, isOpen] = useModal(Modal.ArchiveIndividualDialog);
  const handleSave = () => {};

  return (
    <BaseDialog
      onClose={close}
      open={isOpen}
      title={'Archive Individual?'}
      primaryAction={{
        text: isArchive ? 'Un-Archive' : 'Archive',
        onClick: handleSave,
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
          Are you sure you want to {isArchive ? 'un-archive' : 'archive'} {name}?
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
