import { BaseDialog, BaseDialogProps } from '@/components';
import { Stack, TextField, Typography } from '@mui/material';
import { useForm } from 'react-hook-form';

export interface EditConsolidatedGroupNameDialogProps extends BaseDialogProps {
  title: string;
  name: string;
  description?: string;
  onClose: () => void;
}

export const EditConsolidatedGroupNameDialog = ({
  title,
  name,
  actions,
  onClose,
  ...rest
}: EditConsolidatedGroupNameDialogProps) => {
  const { register, handleSubmit } = useForm<{ name: string }>({
    defaultValues: {
      name,
    },
  });

  const handleSave = () => {
    handleSubmit(
      (data) => {
        // TODO: Add submit logic here
        console.log('submit', data);
        onClose();
      },
      () => {
        // TODO: Add error logic here
        console.log('error');
      }
    )();
  };

  return (
    <BaseDialog
      onClose={onClose}
      title={title}
      actions={actions}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'text',
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: onClose,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      {...rest}
    >
      <Stack spacing={2}>
        <Typography whiteSpace={'preserve-breaks'}>
          Please enter a name for the consolidated Lending Group. {'\n'} This name is used to group unrelated entities
          together.
        </Typography>

        <TextField fullWidth {...register('name')} />
      </Stack>
    </BaseDialog>
  );
};
