import { zodResolver } from '@hookform/resolvers/zod';
import { Stack, TextField, Typography } from '@mui/material';
import { useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { useUpdateRoleTree } from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { EditConsolidatedGroupNameSchemaType, editConsolidatedGroupNameSchema } from '../../../../schemas';
import { BaseDialog, BaseDialogProps } from '../../../common/BaseDialog/BaseDialog.component';
import { FieldWrapper } from '../../../Forms/FieldWrapper/FieldWrapper.component';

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
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<EditConsolidatedGroupNameSchemaType>({
    defaultValues: {
      name,
    },
    resolver: zodResolver(editConsolidatedGroupNameSchema),
  });
  const { mutate: updateRoleTree, isLoading: updateRoleTreeIsLoading } = useUpdateRoleTree();
  const { application } = useParams();
  const notifications = useNotifications();

  const handleSave = () => {
    handleSubmit(
      (data) => {
        updateRoleTree(
          { application, consolidatedGroupName: data.name },
          {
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
          loading: updateRoleTreeIsLoading,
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

        <FieldWrapper
          fieldId={'name'}
          label="Name"
          error={!!errors.name}
          errorMessage={errors.name?.message}
          renderField={(error, id) => <TextField id={id} error={error} fullWidth {...register('name')} />}
        />
      </Stack>
    </BaseDialog>
  );
};
