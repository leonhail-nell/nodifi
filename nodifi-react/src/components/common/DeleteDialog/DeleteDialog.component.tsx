import { BaseDialog, BaseDialogProps } from '@/components';
import { Typography } from '@mui/material';

export interface DeleteDialogProps extends BaseDialogProps {
  title: string;
  description?: string;
  isLoading?: boolean;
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
        text: 'Delete',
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
