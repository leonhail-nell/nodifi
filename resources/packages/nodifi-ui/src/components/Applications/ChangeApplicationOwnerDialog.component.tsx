import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Controller, useForm, useWatch } from 'react-hook-form';
import { Modal } from '../../constants';
import { useAccessibleUsers, useApplication, useChangeApplicationOwner, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { changeApplicationOwnerSchema, ChangeApplicationOwnerSchemaType } from '../../schemas';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

export const ChangeApplicationOwnerDialog = ({ application }: { application?: string }) => {
  const { data, isSuccess } = useApplication(application);
  const { data: assignees, isFetching: isFetchingAssignees } = useAccessibleUsers({});
  const { addNotification } = useNotifications();
  const { mutate: changeApplicationOwner, isPending } = useChangeApplicationOwner();

  const methods = useForm<ChangeApplicationOwnerSchemaType>({
    resolver: zodResolver(changeApplicationOwnerSchema),
    defaultValues: {
      assignTo: '',
    },
    mode: 'onBlur',
    ...(isSuccess && data
      ? {
          values: {
            assignTo: data.ownerId || '',
          },
        }
      : {}),
  });

  const {
    handleSubmit,
    formState: { errors },
    control,
  } = methods;

  const [, close, isOpen] = useModal(Modal.ChangeApplicationOwnerDialog);
  const assignedTo = useWatch({
    control,
    name: 'assignTo',
  });

  const isDisabled = useMemo(() => {
    return isPending || assignedTo === data?.ownerId;
  }, [isPending, assignedTo, data?.ownerId]);

  const handleSubmitApplicationOwner = useCallback(() => {
    handleSubmit(
      (data) => {
        changeApplicationOwner(
          {
            application,
            data: { assignTo: data.assignTo },
          },
          {
            onSuccess: () => {
              close();
              addNotification({
                title: 'Changes have been saved.',
                severity: 'success',
              });
            },
            onError: () => {
              addNotification({
                title: 'Error updating application owner.',
                severity: 'error',
              });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, changeApplicationOwner, application, close, addNotification]);

  return (
    <BaseDialog
      title={'Change Assigned User'}
      primaryAction={{
        text: 'Update',
        onClick: handleSubmitApplicationOwner,
        buttonProps: {
          variant: 'text',
          color: 'primary',
          loading: isPending,
          disabled: isDisabled,
        },
      }}
      secondaryAction={{
        text: 'Cancel',
        onClick: close,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={close}
      maxWidth="xs"
    >
      <Stack sx={{ pb: 2 }}>
        <FieldWrapper
          fieldId={'assignTo'}
          label={'Assigned To'}
          error={!!errors.assignTo}
          errorMessage={errors.assignTo?.message}
          renderField={(error, id) => (
            <Controller
              control={control}
              name={'assignTo'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={id}
                  onChange={(_, data) => {
                    onChange(data?.id ?? null);
                  }}
                  loading={isFetchingAssignees}
                  getOptionLabel={(option) => option.name}
                  value={assignees?.find((assignee) => assignee.id === value)}
                  isOptionEqualToValue={(option, value) => option.id === value?.id}
                  options={assignees ?? []}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  disableClearable
                  fullWidth
                />
              )}
            />
          )}
        />
      </Stack>
    </BaseDialog>
  );
};
