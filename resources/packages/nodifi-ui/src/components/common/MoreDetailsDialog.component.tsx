import WarningAmberIcon from '@mui/icons-material/WarningAmber';
import { Stack, Typography } from '@mui/material';
import { BaseDialog, BaseDialogProps } from './BaseDialog/BaseDialog.component';

interface MoreDetailsDialogProps extends BaseDialogProps {
  title: string;
  description?: string;
  onClose: () => void;
  onCancel: () => void;
}

export const MoreDetailsDialog = ({
  title,
  description,
  onCancel,
  actions,
  onClose,
  children,
  ...rest
}: MoreDetailsDialogProps) => {
  return (
    <BaseDialog
      onClose={onClose}
      title={title}
      actions={actions}
      primaryAction={{
        text: 'Cancel',
        onClick: onCancel,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      {...rest}
    >
      <Stack spacing={2}>
        <WarningAmberIcon fontSize="large" color={'warning'} />
        <Typography variant="h6">SMS Unavailable</Typography>
        {description && <Typography whiteSpace={'preserve-breaks'}>{description}</Typography>}
        {children}
      </Stack>
    </BaseDialog>
  );
};
