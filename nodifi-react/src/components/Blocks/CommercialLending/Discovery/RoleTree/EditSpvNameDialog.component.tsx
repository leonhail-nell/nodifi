import { BaseDialog, BaseDialogProps } from '@/components';
import { useUpdateSpv } from '@/hooks';
import { useNotifications } from '@/providers';
import { Stack, TextField, Typography } from '@mui/material';
import { useForm } from 'react-hook-form';
import { useParams, useRevalidator } from 'react-router-dom';

export interface EditSpvDialogProps extends BaseDialogProps {
  title: string;
  purpose: string;
  description?: string;
  onClose: () => void;
}

export const EditSpvNameDialog = ({ title, purpose, actions, onClose, ...rest }: EditSpvDialogProps) => {
  const { register, handleSubmit } = useForm<{ purpose: string }>({
    defaultValues: {
      purpose,
    },
    values: {
      purpose,
    },
  });
  const updateSpv = useUpdateSpv();
  const { application, structure } = useParams();
  const notifications = useNotifications();
  const revalidator = useRevalidator();

  const handleSave = () => {
    handleSubmit(
      (data) => {
        updateSpv.mutate(
          { application, spv: structure, purpose: data.purpose },
          {
            onSuccess: () => {
              revalidator.revalidate();
            },
            onError: () => {
              notifications.addNotification({
                description: 'Error updating single purpose vehicle purpose',
                severity: 'error',
              });
            },
          }
        );
        onClose();
      },
      (errors) => {
        // TODO: Remove after integration has been tested
        console.log('EditSpvPurposeDialog errors', errors);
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
        <Typography>Please enter a purpose for the special purpose vehicle.</Typography>

        <TextField fullWidth {...register('purpose')} />
      </Stack>
    </BaseDialog>
  );
};
