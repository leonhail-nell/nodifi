import { Typography } from '@mui/material';
import { BaseDialog, BaseDialogProps } from './BaseDialog/BaseDialog.component';

export interface DeleteDialogProps extends BaseDialogProps {
  title: string;
  description?: string;
  isLoading?: boolean;
  primaryActionText?: string;
  onClose: () => void;
  onDelete: () => void;
  onCancel: () => void;
}

export const DeleteDialog = ({
  title,
  description,
  onDelete,
  onCancel,
  actions,
  isLoading,
  primaryActionText = 'Delete',
  onClose,
  children,
  ...rest
}: DeleteDialogProps) => {
  return (
    <BaseDialog
      onClose={onClose}
      title={title}
      actions={actions}
      primaryAction={{
        text: primaryActionText,
        onClick: onDelete,
        buttonProps: {
          variant: 'text',
          color: 'error',
          loading: isLoading,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: onCancel,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      {...rest}
    >
      {description && <Typography whiteSpace={'preserve-breaks'}>{description}</Typography>}
      {children}
    </BaseDialog>
  );
};
