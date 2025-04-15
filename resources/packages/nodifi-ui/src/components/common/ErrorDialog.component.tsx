import { Typography } from '@mui/material';
import { BaseDialog, BaseDialogProps } from './BaseDialog/BaseDialog.component';

export interface ErrorDialogProps extends BaseDialogProps {
  title: string;
  description?: string;
  primaryActionText?: string;
  onClose: () => void;
}

export const ErrorDialog = ({
  title,
  description,
  actions,
  primaryActionText = 'Close',
  onClose,
  children,
  ...rest
}: ErrorDialogProps) => {
  return (
    <BaseDialog
      onClose={onClose}
      title={title}
      actions={actions}
      primaryAction={{
        text: primaryActionText,
        onClick: onClose,
        buttonProps: {
          variant: 'text',
          color: 'error',
        },
      }}
      {...rest}
    >
      {description && <Typography whiteSpace={'preserve-breaks'}>{description}</Typography>}
      {children}
    </BaseDialog>
  );
};
