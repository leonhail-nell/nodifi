import { zodResolver } from '@hookform/resolvers/zod';
import { Box, TextField } from '@mui/material';
import { useCallback } from 'react';
import { useForm } from 'react-hook-form';
import { Modal } from '../../constants/modal';
import { useModal, useUpdateApplicationDescription, useValidatedParams } from '../../hooks';
import { useNotifications } from '../../providers';
import { EditApplicationDescriptionSchemaType, editApplicationDescriptionSchema } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { BaseDialog } from './BaseDialog/BaseDialog.component';

interface EditApplicationDescriptionDialogProps {
  description?: string | null;
}

export const EditApplicationDescriptionDialog = ({ description }: EditApplicationDescriptionDialogProps) => {
  const {
    register,
    handleSubmit,
    reset,
    formState: { errors },
  } = useForm<EditApplicationDescriptionSchemaType>({
    defaultValues: {
      description: description ?? '',
    },
    values: {
      description: description ?? '',
    },
    mode: 'onBlur',
    resolver: zodResolver(editApplicationDescriptionSchema),
  });
  const { mutate: updateDescription, isPending } = useUpdateApplicationDescription();
  const { application } = useValidatedParams('application');
  const { addNotification } = useNotifications();
  const [, closeDialog, dialogOpen] = useModal(Modal.EditApplicationDescriptionDialog);

  const handleClose = useCallback(() => {
    closeDialog();
    reset();
  }, [closeDialog, reset]);

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateDescription(
          { application, description: data.description },
          {
            onSuccess: () => {
              handleClose();
              addNotification({
                description: 'Successfully updated description',
                severity: 'success',
              });
            },
            onError: () => {
              addNotification({
                description: 'Error updating description',
                severity: 'error',
              });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, updateDescription, application, handleClose, addNotification]);

  return (
    <BaseDialog
      title="Deal Description"
      open={dialogOpen}
      onClose={handleClose}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'text',
          loading: isPending,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'text',
        },
      }}
    >
      <Box paddingY={0.5}>
        <FieldWrapper
          fieldId={'description'}
          label="Description"
          error={!!errors.description}
          errorMessage={errors.description?.message}
          renderField={(error, id) => <TextField id={id} error={error} fullWidth {...register('description')} />}
        />
      </Box>
    </BaseDialog>
  );
};
