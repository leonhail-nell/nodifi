import { Stack, Typography } from '@mui/material';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';

interface SendForApprovalDialogProps {
  isOpen: boolean;
  onClose: () => void;
}

export const SendForApprovalDialog = ({ isOpen, onClose }: SendForApprovalDialogProps) => {
  return (
    <BaseDialog
      title={'Agreement Sent for Approval'}
      primaryAction={{
        text: 'Close',
        onClick: onClose,
        buttonProps: {
          variant: 'text',
        },
      }}
      open={isOpen}
      onClose={onClose}
    >
      <Stack spacing={2}>
        <Typography>
          A notification has been sent for this agreement to be reviewed and approved by your groups managers.
        </Typography>
      </Stack>
    </BaseDialog>
  );
};
