import EditOutlined from '@mui/icons-material/EditOutlined';
import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { TypeOfNodifiEnumValuesApplicationStage, TypeOfNodifiEnumValuesApplicationStatus } from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { EnablementApplicationStatusStageOptions, Modal } from '../../constants';
import { useAccessibleUsers, useBulkAssignApplications, useBulkUpdateApplicationStatus } from '../../hooks';
import { useModal } from '../../hooks/useModal';
import { useNotifications } from '../../providers';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

interface BulkEditApplicationsDialogProps {
  applications: App.Data.Applications.ApplicationRowData[];
  onSuccess?: () => void;
}

interface StatusStageOption {
  status: TypeOfNodifiEnumValuesApplicationStatus;
  stage: TypeOfNodifiEnumValuesApplicationStage;
}

const statusStageOptions: StatusStageOption[] = (
  Object.entries(EnablementApplicationStatusStageOptions) as [
    TypeOfNodifiEnumValuesApplicationStatus,
    readonly TypeOfNodifiEnumValuesApplicationStage[],
  ][]
).flatMap(([status, stages]) => stages.map((stage) => ({ status, stage })));

export const BulkEditApplicationsDialog = ({ applications, onSuccess }: BulkEditApplicationsDialogProps) => {
  const [, close, isOpen] = useModal(Modal.BulkEditApplicationsDialog);
  const { data: assignees, isFetching: isFetchingAssignees } = useAccessibleUsers({
    canOwnApplications: true,
    enabled: isOpen,
  });
  const { addNotification } = useNotifications();
  const { mutate: bulkAssign, isPending: isAssigning } = useBulkAssignApplications();
  const { mutate: bulkUpdateStatus, isPending: isUpdatingStatus } = useBulkUpdateApplicationStatus();

  const [selectedAssignee, setSelectedAssignee] = useState<{ id: string; name: string } | null>(null);
  const [selectedStatusStage, setSelectedStatusStage] = useState<StatusStageOption | null>(null);

  const isPending = isAssigning || isUpdatingStatus;

  const isDisabled = useMemo(() => {
    return isPending || (!selectedAssignee && !selectedStatusStage) || applications.length === 0;
  }, [isPending, selectedAssignee, selectedStatusStage, applications.length]);

  const handleClose = useCallback(() => {
    setSelectedAssignee(null);
    setSelectedStatusStage(null);
    close();
  }, [close]);

  const handleSuccess = useCallback(() => {
    setSelectedAssignee(null);
    setSelectedStatusStage(null);
    close();
    addNotification({
      title: `${applications.length} application(s) updated successfully.`,
      severity: 'success',
    });
    onSuccess?.();
  }, [applications.length, close, addNotification, onSuccess]);

  const handleError = useCallback(() => {
    addNotification({
      title: 'Error updating applications.',
      severity: 'error',
    });
  }, [addNotification]);

  const handleSubmit = useCallback(() => {
    const guids = applications.map((app) => app.guid);

    if (selectedAssignee && selectedStatusStage) {
      bulkAssign(
        { applications: guids, ownerUserId: selectedAssignee.id },
        {
          onSuccess: () => {
            bulkUpdateStatus(
              { applications: guids, status: selectedStatusStage.status, stage: selectedStatusStage.stage },
              { onSuccess: handleSuccess, onError: handleError }
            );
          },
          onError: handleError,
        }
      );
    } else if (selectedAssignee) {
      bulkAssign(
        { applications: guids, ownerUserId: selectedAssignee.id },
        { onSuccess: handleSuccess, onError: handleError }
      );
    } else if (selectedStatusStage) {
      bulkUpdateStatus(
        { applications: guids, status: selectedStatusStage.status, stage: selectedStatusStage.stage },
        { onSuccess: handleSuccess, onError: handleError }
      );
    }
  }, [bulkAssign, bulkUpdateStatus, applications, selectedAssignee, selectedStatusStage, handleSuccess, handleError]);

  return (
    <BaseDialog
      title={'Bulk Edit Applications'}
      primaryAction={{
        text: 'Update',
        onClick: handleSubmit,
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
        onClick: handleClose,
        buttonProps: {
          variant: 'text',
          color: 'inherit',
        },
      }}
      open={isOpen}
      onClose={handleClose}
      maxWidth="xs"
    >
      <Stack spacing={2} sx={{ pb: 2 }}>
        <Typography variant="body2" color="text.secondary">
          {applications.length} application{applications.length !== 1 ? 's' : ''} selected
        </Typography>

        <FieldWrapper
          fieldId={'assignTo'}
          label={'Assign To'}
          renderField={(_, id) => (
            <Autocomplete
              id={id}
              onChange={(_, data) => setSelectedAssignee(data)}
              loading={isFetchingAssignees}
              getOptionLabel={(option) => option.name}
              value={selectedAssignee}
              isOptionEqualToValue={(option, value) => option.id === value?.id}
              options={assignees?.data ?? []}
              renderInput={(params) => <TextField {...params} placeholder="Select a user" />}
              fullWidth
            />
          )}
        />

        <FieldWrapper
          fieldId={'statusStage'}
          label={'Status & Stage'}
          renderField={(_, id) => (
            <Autocomplete
              id={id}
              onChange={(_, data) => setSelectedStatusStage(data)}
              value={selectedStatusStage}
              options={statusStageOptions}
              groupBy={(option) => option.status}
              getOptionLabel={(option) => `${option.status} • ${option.stage}`}
              renderOption={({ key, ...props }, option) => (
                <li key={key} {...props}>
                  {option.stage}
                </li>
              )}
              isOptionEqualToValue={(option, value) => option.status === value?.status && option.stage === value?.stage}
              renderInput={(params) => <TextField {...params} placeholder="Select a status & stage" />}
              fullWidth
            />
          )}
        />
      </Stack>
    </BaseDialog>
  );
};
