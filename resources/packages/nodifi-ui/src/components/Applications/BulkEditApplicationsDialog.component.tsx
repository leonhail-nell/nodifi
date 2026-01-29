import { zodResolver } from '@hookform/resolvers/zod';
import EditOutlined from '@mui/icons-material/EditOutlined';
import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { Controller, useForm, useWatch } from 'react-hook-form';
import { Modal } from '../../constants';
import { useAccessibleUsers, useBulkAssignApplications } from '../../hooks';
import { useModal } from '../../hooks/useModal';
import { useNotifications } from '../../providers';
import { changeApplicationOwnerSchema, ChangeApplicationOwnerSchemaType } from '../../schemas';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface BulkEditApplicationsDialogProps {
  applications: App.Data.Applications.ApplicationRowData[];
  onSuccess?: () => void;
}

export const BulkEditApplicationsDialog = ({ applications, onSuccess }: BulkEditApplicationsDialogProps) => {
  const [, close, isOpen] = useModal(Modal.BulkEditApplicationsDialog);
  const { data: assignees, isFetching: isFetchingAssignees } = useAccessibleUsers({
    canOwnApplications: true,
    enabled: isOpen,
  });
  const { addNotification } = useNotifications();
  const { mutate: bulkAssign, isPending } = useBulkAssignApplications();

  const methods = useForm<ChangeApplicationOwnerSchemaType>({
    resolver: zodResolver(changeApplicationOwnerSchema),
    defaultValues: {
      assignTo: '',
    },
    mode: 'onBlur',
  });

  const {
    handleSubmit,
    formState: { errors },
    control,
  } = methods;

  const assignedTo = useWatch({
    control,
    name: 'assignTo',
  });

  const isDisabled = useMemo(() => {
    return isPending || !assignedTo || applications.length === 0;
  }, [isPending, assignedTo, applications.length]);

  const handleSubmitBulkAssign = useCallback(() => {
    handleSubmit(
      (data) => {
        const guids = applications.map((app) => app.guid);
        bulkAssign(
          {
            applications: guids,
            ownerUserId: data.assignTo,
          },
          {
            onSuccess: (response) => {
              close();
              addNotification({
                title: `${response.assigned} application(s) assigned successfully.`,
                severity: 'success',
              });
              onSuccess?.();
            },
            onError: () => {
              addNotification({
                title: 'Error assigning applications.',
                severity: 'error',
              });
            },
          }
        );
      },
      (formErrors) => console.error('Form errors: ', formErrors)
    )();
  }, [handleSubmit, bulkAssign, applications, close, addNotification, onSuccess]);

  return (
    <BaseDialog
      title={'Bulk Edit Applications'}
      primaryAction={{
        text: 'Update',
        onClick: handleSubmitBulkAssign,
        buttonProps: {
          variant: 'text',
          color: 'primary',
          loading: isPending,
          disabled: isDisabled,
          startIcon: <EditOutlined />,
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
      <Stack spacing={2} sx={{ pb: 2 }}>
        <Typography variant="body2" color="text.secondary">
          {applications.length} application{applications.length !== 1 ? 's' : ''} selected
        </Typography>

        <FieldWrapper
          fieldId={'assignTo'}
          label={'Assign To'}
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
                  value={assignees?.data?.find((assignee) => assignee.id === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.id === value?.id}
                  options={assignees?.data ?? []}
                  renderInput={(params) => (
                    <TextField {...params} error={error} {...field} inputRef={ref} placeholder="Select a user" />
                  )}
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
