import { Typography } from '@mui/material';
import { Modal } from '../../../../constants';
import { useModal } from '../../../../hooks';
import { BaseDialog } from '../../../common/BaseDialog/BaseDialog.component';

export interface SetPrimaryScenarioDialogProps {
  title: string;
  error?: string;
}

export const UpdatePrimaryScenarioDialog = ({ title, error }: SetPrimaryScenarioDialogProps) => {
  const [, close, isOpen] = useModal(Modal.UpdatePrimaryScenarioDialog);

  return (
    <BaseDialog
      onClose={close}
      title={title}
      secondaryAction={{
        text: 'Close',
        onClick: close,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
    >
      {error ? (
        <Typography>{error}</Typography>
      ) : (
        <Typography>Loan details have been updated to match this scenario.</Typography>
      )}
    </BaseDialog>
  );
};
