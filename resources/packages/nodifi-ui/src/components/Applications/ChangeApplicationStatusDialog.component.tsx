import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Stack, TextField } from '@mui/material';
import {
  EnumsApplicationsClosedReason,
  NodifiEnumValuesApplicationStage,
  NodifiEnumValuesApplicationStatus,
  TypeOfNodifiEnumValuesApplicationStage,
  TypeOfNodifiEnumValuesApplicationStatus,
} from '@nodifi/types';
import { fromIsoDate } from '@nodifi/utils';
import { type SyntheticEvent, useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router';
import { DateFormat, EnablementApplicationStatusStageOptions, Modal } from '../../constants';
import { useApplication, useChangeApplicationStatus, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { ChangeApplicationStatusSchemaType, changeApplicationStatusSchema } from '../../schemas';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { DatePickerField } from '../Forms/DatePickerField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

const submittedStages: TypeOfNodifiEnumValuesApplicationStage[] = [
  NodifiEnumValuesApplicationStage.SubmittedToLender,
  NodifiEnumValuesApplicationStage.ReferredByLender,
  NodifiEnumValuesApplicationStage.DeferredByLender,
];

const approvedStages: TypeOfNodifiEnumValuesApplicationStage[] = [
  NodifiEnumValuesApplicationStage.ApprovedWithConditions,
  NodifiEnumValuesApplicationStage.TaxInvoiceRequested,
  NodifiEnumValuesApplicationStage.InsuranceOfferingSent,
  NodifiEnumValuesApplicationStage.FinalModificationsRFS,
  NodifiEnumValuesApplicationStage.FinalModificationsWOAA,
  NodifiEnumValuesApplicationStage.FinalModificationsApproved,
  NodifiEnumValuesApplicationStage.WithSourcingAgent,
];

interface StatusStageOption {
  status: TypeOfNodifiEnumValuesApplicationStatus;
  stage: TypeOfNodifiEnumValuesApplicationStage;
}

export const ChangeApplicationStatusDialog = () => {
  const { application } = useParams();
  const { data, isSuccess } = useApplication(application);
  const { addNotification } = useNotifications();
  const changeApplicationStatus = useChangeApplicationStatus();

  const methods = useForm<ChangeApplicationStatusSchemaType>({
    resolver: zodResolver(changeApplicationStatusSchema),
    defaultValues: {
      status: NodifiEnumValuesApplicationStatus.Draft,
      stage: NodifiEnumValuesApplicationStage.Active,
      submittedDate: null,
      approvedDate: null,
      settlementDate: null,
      closedDate: null,
      closedReason: null,
    },
    mode: 'onChange',
    ...(isSuccess && data
      ? {
          values: {
            stage: data.stage,
            status: data.status,
            submittedDate: data.submittedToLenderAt ? fromIsoDate(data.submittedToLenderAt) : null,
            approvedDate: data.approvedAt ? fromIsoDate(data.approvedAt) : null,
            settlementDate: data.settledAt ? fromIsoDate(data.settledAt) : null,
            closedDate: data.closedAt ? fromIsoDate(data.closedAt) : null,
            closedReason: data.closedReason ?? null,
          },
        }
      : {}),
  });

  const {
    handleSubmit,
    watch,
    formState: { errors },
    control,
    setValue,
    getValues,
  } = methods;

  const [, close, isOpen] = useModal(Modal.ChangeApplicationStatusDialog);

  const statusValue: TypeOfNodifiEnumValuesApplicationStatus = watch('status');
  const stageValue: TypeOfNodifiEnumValuesApplicationStage = watch('stage');

  const statusStageOptions: StatusStageOption[] = useMemo(() => {
    const entries = Object.entries(EnablementApplicationStatusStageOptions) as [
      TypeOfNodifiEnumValuesApplicationStatus,
      readonly TypeOfNodifiEnumValuesApplicationStage[],
    ][];
    const filtered =
      data?.status !== NodifiEnumValuesApplicationStatus.Draft
        ? entries.filter(([status]) => status !== NodifiEnumValuesApplicationStatus.Draft)
        : entries;
    return filtered.flatMap(([status, stages]) => stages.map((stage) => ({ status, stage })));
  }, [data?.status]);

  const currentStatusStage: StatusStageOption | undefined = useMemo(() => {
    if (!statusValue || !stageValue) return undefined;
    return { status: statusValue, stage: stageValue };
  }, [statusValue, stageValue]);

  const handleStatusStageChange = useCallback(
    (_: SyntheticEvent, newValue: StatusStageOption | null) => {
      if (!newValue) return;
      const { status: newStatus, stage: newStage } = newValue;
      setValue('status', newStatus);
      setValue('stage', newStage);

      // Set the date for the new status (only the one being changed)
      if (newStatus === NodifiEnumValuesApplicationStatus.Submitted) {
        setValue('submittedDate', new Date());
      } else if (newStatus === NodifiEnumValuesApplicationStatus.Approved) {
        setValue('approvedDate', new Date());
      } else if (newStatus === NodifiEnumValuesApplicationStatus.ClosedWon) {
        setValue('settlementDate', new Date());
        setValue('closedDate', new Date());
      } else if (newStatus === NodifiEnumValuesApplicationStatus.ClosedLost) {
        setValue('closedDate', new Date());
        setValue('closedReason', data?.closedReason ?? null);
      }

      // Get updated values and enforce ordering
      const submitted = getValues('submittedDate');
      const approved = getValues('approvedDate');
      const settled = getValues('settlementDate');

      if (approved && !submitted) setValue('submittedDate', approved);
      if (settled && !approved) setValue('approvedDate', settled);
      if (settled && !submitted) setValue('submittedDate', settled);
    },
    [setValue, getValues, data]
  );

  const handleSubmitApplicationStatus = useCallback(() => {
    handleSubmit(
      (formData) => {
        changeApplicationStatus.mutate(
          {
            application,
            data: formData,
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
                title: 'Error changing application status',
                severity: 'error',
              });
            },
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, application, addNotification, changeApplicationStatus, close]);

  return (
    <BaseDialog
      title={'Change Application Status'}
      titleProps={{
        variant: 'h2',
      }}
      primaryAction={{
        text: 'Submit',
        onClick: handleSubmitApplicationStatus,
        buttonProps: {
          variant: 'contained',
          color: 'primary',
          loading: changeApplicationStatus.isPending,
          disabled: changeApplicationStatus.isPending,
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
          fieldId={'statusStage'}
          label="Status & Stage"
          error={!!errors?.status || !!errors?.stage}
          errorMessage={errors?.status?.message || errors?.stage?.message}
          renderField={(error) => (
            <Autocomplete
              value={currentStatusStage}
              onChange={handleStatusStageChange}
              options={statusStageOptions}
              groupBy={(option) => option.status}
              getOptionLabel={(option) => `${option.status} • ${option.stage}`}
              renderOption={({ key, ...props }, option) => (
                <li key={key} {...props}>
                  {option.stage}
                </li>
              )}
              isOptionEqualToValue={(option, value) => option.status === value?.status && option.stage === value?.stage}
              renderInput={(params) => <TextField {...params} error={error} />}
              disableClearable
              fullWidth
            />
          )}
        />
        {statusValue === NodifiEnumValuesApplicationStatus.Submitted && submittedStages.includes(stageValue) && (
          <FieldWrapper
            fieldId={'submittedDate'}
            label={'Submitted Date'}
            error={!!errors.submittedDate}
            errorMessage={errors.submittedDate?.message}
            renderField={(error, id) => (
              <DatePickerField
                id={id}
                control={control}
                name={'submittedDate'}
                format={DateFormat.DAY_MONTH_YEAR}
                error={error}
                disableFuture
              />
            )}
          />
        )}
        {statusValue === NodifiEnumValuesApplicationStatus.Approved && approvedStages.includes(stageValue) && (
          <FieldWrapper
            fieldId={'approvedDate'}
            label={'Approved Date'}
            error={!!errors.approvedDate}
            errorMessage={errors.approvedDate?.message}
            renderField={(error, id) => (
              <DatePickerField
                id={id}
                control={control}
                name={'approvedDate'}
                format={DateFormat.DAY_MONTH_YEAR}
                error={error}
                disableFuture
              />
            )}
          />
        )}
        {statusValue === NodifiEnumValuesApplicationStatus.ClosedWon &&
          stageValue === NodifiEnumValuesApplicationStage.ClosedWon && (
            <FieldWrapper
              fieldId={'settlementDate'}
              label={'Settlement Date'}
              error={!!errors.settlementDate}
              errorMessage={errors.settlementDate?.message}
              renderField={(error, id) => (
                <DatePickerField
                  id={id}
                  control={control}
                  name={'settlementDate'}
                  format={DateFormat.DAY_MONTH_YEAR}
                  error={error}
                  disableFuture
                />
              )}
            />
          )}
        {statusValue === NodifiEnumValuesApplicationStatus.ClosedLost && (
          <FieldWrapper
            fieldId={'closedReason'}
            label={'Closed Reason'}
            error={!!errors.closedReason}
            errorMessage={errors.closedReason?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name={'closedReason'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    {...field}
                    value={value}
                    onChange={(_, newValue) => onChange(newValue)}
                    options={Object.values(EnumsApplicationsClosedReason)}
                    renderInput={(params) => <TextField {...params} inputRef={ref} error={error} />}
                  />
                )}
              />
            )}
          />
        )}
      </Stack>
    </BaseDialog>
  );
};
