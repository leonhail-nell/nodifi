import { Typography } from '@mui/material';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { BaseDialog } from '../../../common/BaseDialog/BaseDialog.component';

export interface SetPrimaryScenarioDialogProps {
  title: string;
  isLoading: boolean;
  onSetPrimary: () => void;
}

export const SetPrimaryScenarioDialog = ({
  title,
  isLoading,
  onSetPrimary,
  ...rest
}: SetPrimaryScenarioDialogProps) => {
  const [, close, isOpen] = useModal(Modal.SetPrimaryScenarioDialog);

  return (
    <BaseDialog
      onClose={close}
      title={title}
      primaryAction={{
        text: 'Set As Primary',
        onClick: onSetPrimary,
        buttonProps: {
          variant: 'text',
          loading: isLoading,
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
      open={isOpen}
      {...rest}
    >
      <Typography>Loan details will be updated to match this scenario. Are you sure you want to continue?</Typography>
    </BaseDialog>
  );
};
