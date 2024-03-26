import { BaseDialog, BaseDialogProps } from '@/components';
import { useUpdateRoleTree } from '@/hooks';
import { useNotifications } from '@/providers';
import { Stack, TextField, Typography } from '@mui/material';
import { useForm } from 'react-hook-form';
import { useParams, useRevalidator } from 'react-router-dom';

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
  const updateRoleTree = useUpdateRoleTree();
  const { application } = useParams();
  const notifications = useNotifications();
  const revalidator = useRevalidator();

  const handleSave = () => {
    handleSubmit(
      (data) => {
        updateRoleTree.mutate(
          { application, consolidatedGroupName: data.name },
          {
            onSuccess: () => {
              revalidator.revalidate();
            },
            onError: () => {
              notifications.addNotification({
                description: 'Error updating consolidated group name',
                severity: 'error',
              });
            },
          }
        );
        onClose();
      },
      (errors) => {
        // TODO: Remove after integration has been tested
        console.log('EditConsolidatedGroupNameDialog errors', errors);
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
        <Stack>
          <Typography>Please enter a name for the Consolidated Lending Group.</Typography>

          <Typography>This name is used to group unrelated entities together.</Typography>
        </Stack>

        <TextField fullWidth {...register('name')} />
      </Stack>
    </BaseDialog>
  );
};
