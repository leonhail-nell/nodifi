import DeleteOutline from '@mui/icons-material/DeleteOutline';
import { Stack, TextField, Typography } from '@mui/material';
import { useForm } from 'react-hook-form';
import { useParams, useRevalidator } from 'react-router-dom';
import { useUpdateGuarantor } from '../../hooks';
import { useNotifications } from '../../providers';
import { BaseDialog, BaseDialogProps } from '../common/BaseDialog/BaseDialog.component';

export interface EditGuarantorDialogProps extends BaseDialogProps {
  title: string;
  purpose: string;
  description?: string;
  onClose: () => void;
  onDelete?: () => void;
}

export const EditGuarantorDialog = ({
  title,
  purpose,
  actions,
  onClose,
  onDelete,
  ...rest
}: EditGuarantorDialogProps) => {
  const { register, handleSubmit } = useForm<{ purpose: string }>({
    defaultValues: {
      purpose,
    },
    values: {
      purpose,
    },
  });
  const { mutate: updateGuarantor, isPending: updateGuarantorIsLoading } = useUpdateGuarantor();
  const { application, structure } = useParams();
  const notifications = useNotifications();
  const revalidator = useRevalidator();

  const handleSave = () => {
    handleSubmit(
      (data) => {
        updateGuarantor(
          { application, guarantor: structure, purpose: data.purpose },
          {
            onSuccess: () => {
              revalidator.revalidate();
            },
            onError: () => {
              notifications.addNotification({
                description: 'Error updating additional entity',
                severity: 'error',
              });
            },
          }
        );
        onClose();
      },
      (errors) => console.error('Form errors: ', errors)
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
          loading: updateGuarantorIsLoading,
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
      tertiaryAction={
        onDelete && {
          text: 'Delete Structure',
          onClick: onDelete,
          icon: DeleteOutline,
          buttonProps: {
            variant: 'text',
            color: 'error',
          },
        }
      }
      {...rest}
    >
      <Stack spacing={2}>
        <Typography>Please enter a purpose for the additional entity.</Typography>

        <TextField fullWidth {...register('purpose')} />
      </Stack>
    </BaseDialog>
  );
};
