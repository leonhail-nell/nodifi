import { zodResolver } from '@hookform/resolvers/zod';
import { Stack } from '@mui/material';
import { useCallback } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { BaseDrawerSizes, Modal } from '../../../constants';
import { useGetLenderSubmissionNotes, useModal, useUpdateLenderSubmissionNotes } from '../../../hooks';
import { useNotifications } from '../../../providers';
import { EditLenderSubmissionNotesDrawerSchemaType, editLenderSubmissionNotesSchema } from '../../../schemas';
import { BaseDrawer } from '../../common/BaseDrawer/BaseDrawer.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../../Forms/TextEditorField/TextEditorField.component';

export const EditLenderSubmissionNotesDrawer = () => {
  const { application } = useParams();

  const [, close, isOpen] = useModal(Modal.EditLenderSubmissionNotesDrawer);
  const { data, isSuccess } = useGetLenderSubmissionNotes(application, isOpen, { useErrorBoundary: true });
  const { mutate: updateLoanDetails, isLoading: updatingNotes } = useUpdateLenderSubmissionNotes();
  const { addNotification } = useNotifications();

  const {
    control,
    formState: { errors },
    handleSubmit,
  } = useForm<EditLenderSubmissionNotesDrawerSchemaType>({
    resolver: zodResolver(editLenderSubmissionNotesSchema),
    mode: 'onBlur',
    defaultValues: {
      lenderNotes: '',
    },
    ...(isSuccess && {
      values: {
        lenderNotes: data?.lenderNotes ?? '',
      },
    }),
  });

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        updateLoanDetails(
          {
            application,
            data,
          },
          {
            onSuccess: () => {
              addNotification({
                title: 'Lender notes updated',
                severity: 'success',
              });
              close();
            },
            onError: () => {
              addNotification({
                title: 'Failed to update lender notes',
                severity: 'error',
              });
              close();
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, updateLoanDetails, application, addNotification, close]);

  return (
    <BaseDrawer
      open={isOpen}
      title={'Lender Notes'}
      onClose={() => close()}
      size={{ xs: BaseDrawerSizes.xl }}
      secondaryAction={{
        text: 'Cancel',
        onClick: () => close(),
        buttonProps: {
          variant: 'light',
        },
      }}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          loading: updatingNotes,
        },
      }}
    >
      <Stack spacing={2} height={'100%'}>
        <FieldWrapper
          fieldId={'lenderNotes'}
          error={!!errors.lenderNotes}
          errorMessage={errors.lenderNotes?.message}
          sx={{
            height: '100%',
          }}
          renderField={(error) => (
            <Controller
              control={control}
              name={'lenderNotes'}
              render={({ field: { onChange, onBlur, ref, ...field } }) => (
                <TextEditorField
                  {...field}
                  ref={ref}
                  error={error}
                  editable={true}
                  onChange={onChange}
                  onBlur={onBlur}
                  height={'100%'}
                  sx={(theme) => ({
                    minHeight: theme.spacing(25),
                  })}
                />
              )}
            />
          )}
        />
      </Stack>
    </BaseDrawer>
  );
};
