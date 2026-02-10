import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/DeleteOutline';
import { Stack, TextField } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { BaseDrawerSizes, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { CreateOrEditNoteSchemaType, createOrEditNoteSchema } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { TextEditorField } from '../Forms/TextEditorField/TextEditorField.component';
import { BaseDrawer } from './BaseDrawer/BaseDrawer.component';
import { KeyValue } from './KeyValue.component';

interface CreateOrEditNoteDrawerProps {
  note?: App.Crm.Data.Responses.NoteData;
  onCreate?: (data: CreateOrEditNoteSchemaType) => void;
  onUpdate?: (data: CreateOrEditNoteSchemaType) => void;
  onDelete?: () => void;
  onClose?: () => void;
  isMutating?: boolean;
  isDeleting?: boolean;
}

export const CreateOrEditNoteDrawer = ({
  note,
  onCreate,
  onDelete,
  onUpdate,
  onClose,
  isMutating = false,
  isDeleting = false,
}: CreateOrEditNoteDrawerProps) => {
  const [, , isOpen] = useModal(Modal.CreateOrEditOrganisationNoteDrawer);
  const isEditMode = useMemo(() => !!note, [note]);

  const {
    control,
    register,
    formState: { errors },
    reset,
    handleSubmit,
  } = useForm<CreateOrEditNoteSchemaType>({
    resolver: zodResolver(createOrEditNoteSchema),
    mode: 'onBlur',
    defaultValues: {
      subject: '',
      content: '',
    },
    ...(isOpen && {
      values: {
        subject: note?.subject || '',
        content: note?.content || '',
      },
    }),
  });

  const handleClose = useCallback(() => {
    onClose?.();
    reset();
  }, [onClose, reset]);

  const handleSave = useCallback(() => {
    handleSubmit(
      (data) => {
        if (isEditMode) {
          onUpdate?.({
            ...data,
            subject: data.subject === '' ? 'Note' : data.subject,
          });
          return;
        }

        onCreate?.({
          ...data,
          subject: data.subject === '' ? 'Note' : data.subject,
        });
        reset();
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, isEditMode, onCreate, onUpdate, reset]);

  const handleDelete = useCallback(() => {
    onDelete?.();
  }, [onDelete]);

  return (
    <BaseDrawer
      data-testid={'add-edit-note-drawer'}
      open={isOpen}
      title={isEditMode ? 'Edit Note' : 'Add Note'}
      onClose={handleClose}
      primaryAction={{
        text: 'Save',
        onClick: handleSave,
        buttonProps: {
          variant: 'contained',
          loading: isMutating,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: handleClose,
        buttonProps: {
          variant: 'light',
        },
      }}
      {...(isEditMode && {
        tertiaryAction: {
          text: 'Delete',
          onClick: handleDelete,
          buttonProps: {
            variant: 'text',
            color: 'error',
            loading: isDeleting,
            startIcon: <Delete fontSize={'small'} />,
          },
        },
      })}
      size={{ xs: '100%', md: BaseDrawerSizes.lg }}
    >
      <Stack spacing={1} height={'100%'} overflow={'hidden'}>
        <FieldWrapper
          fieldId={'subject'}
          label={'Subject / Title'}
          error={!!errors.subject}
          errorMessage={errors.subject?.message}
          renderField={(error, id) => <TextField id={id} error={error} {...register('subject')} />}
        />
        <FieldWrapper
          fieldId={'content'}
          error={!!errors.content}
          errorMessage={errors.content?.message}
          sx={{
            flex: 1,
            overflow: 'hidden',
          }}
          renderField={(error) => (
            <Controller
              control={control}
              name={'content'}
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

        {note && note.createdAt && note.updatedAt && (
          <Stack direction={'row'} justifyContent={'flex-start'} mt={2}>
            <KeyValue
              flex={1}
              keyText={'Created'}
              valueText={format(new Date(note.createdAt), "dd/MM/yyyy 'at' h:mmaaa")}
            />
            <KeyValue
              flex={1}
              keyText={'Last Updated'}
              valueText={format(new Date(note.updatedAt), "dd/MM/yyyy 'at' h:mmaaa")}
            />
          </Stack>
        )}
      </Stack>
    </BaseDrawer>
  );
};
