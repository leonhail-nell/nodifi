import DeleteOutline from '@mui/icons-material/DeleteOutline';
import { Stack, TextField, Typography } from '@mui/material';
import { useForm } from 'react-hook-form';
import { useParams, useRevalidator } from 'react-router-dom';
import { useUpdateSpv } from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { BaseDialog, BaseDialogProps } from '../../../common/BaseDialog/BaseDialog.component';

export interface EditSpvDialogProps extends BaseDialogProps {
  title: string;
  purpose: string;
  description?: string;
  spvId?: string;
  onClose: () => void;
  onDelete?: () => void;
}

export const EditSpvDialog = ({ title, purpose, actions, spvId, onClose, onDelete, ...rest }: EditSpvDialogProps) => {
  const { register, handleSubmit } = useForm<{ purpose: string }>({
    defaultValues: {
      purpose,
    },
    values: {
      purpose,
    },
  });
  const { mutate: updateSpv, isLoading: updateSpvIsLoading } = useUpdateSpv();
  const { application, structure } = useParams();
  const notifications = useNotifications();
  const revalidator = useRevalidator();

  const handleSave = () => {
    handleSubmit(
      (data) => {
        updateSpv(
          { application, spv: spvId ?? structure, purpose: data.purpose },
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
          loading: updateSpvIsLoading,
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
