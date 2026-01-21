import { zodResolver } from '@hookform/resolvers/zod';
import { MenuItem, Select, Stack } from '@mui/material';
import {
  NodifiEnumValuesApplicationStage,
  NodifiEnumValuesApplicationStatus,
  TypeOfNodifiEnumValuesApplicationStage,
  TypeOfNodifiEnumValuesApplicationStatus,
} from '@nodifi/types';
import { fromIsoDate } from '@nodifi/utils';
import { useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router';
import { DateFormat, EnablementApplicationStatusStageOptions, Modal } from '../../constants';
import { useApplication, useChangeApplicationStatus, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { ChangeApplicationStatusSchemaType, changeApplicationStatusSchema } from '../../schemas';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { DatePickerField } from '../Forms/DatePickerField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';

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
      settlementDate: new Date(),
    },
    mode: 'onChange',
    ...(isSuccess && data
      ? {
          values: {
            stage: data.stage,
            status: data.status,
            settlementDate: data.settledAt ? fromIsoDate(data?.settledAt) : null,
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
  } = methods;

  const [, close, isOpen] = useModal(Modal.ChangeApplicationStatusDialog);

  const statusValue: TypeOfNodifiEnumValuesApplicationStatus = watch('status');
  const stageValue: TypeOfNodifiEnumValuesApplicationStage = watch('stage');

  const getApplicationStageDefault = useCallback(
    (value: TypeOfNodifiEnumValuesApplicationStatus): TypeOfNodifiEnumValuesApplicationStage =>
      EnablementApplicationStatusStageOptions[value][0],
    []
  );

  const handleSubmitApplicationStatus = useCallback(() => {
    handleSubmit(
      (data) => {
        changeApplicationStatus.mutate(
          {
            application,
            data: { status: data.status, stage: data.stage, settlementDate: data.settlementDate },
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

  const filteredValues = useMemo(() => {
    if (data?.status !== NodifiEnumValuesApplicationStatus.Draft) {
      return Object.values(NodifiEnumValuesApplicationStatus).filter(
        (status) => status !== NodifiEnumValuesApplicationStatus.Draft
      );
    }

    return Object.values(NodifiEnumValuesApplicationStatus);
  }, [data?.status]);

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
          fieldId={'status'}
          label="Status"
          error={!!errors?.status}
          errorMessage={errors?.status?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={`status`}
              render={({ field: { ref, onChange, ...field } }) => (
                <Select
                  inputRef={ref}
                  defaultValue={data?.status}
                  error={error}
                  {...field}
                  onChange={({ target: { value: newValue } }) => {
                    onChange(newValue);
                    setValue(
                      'settlementDate',
                      newValue === NodifiEnumValuesApplicationStatus.ClosedWon ? new Date() : null
                    );
                  }}
                >
                  {filteredValues.map((status) => (
                    <MenuItem
                      key={status}
                      value={status}
                      onClick={() => setValue('stage', getApplicationStageDefault(status), { shouldValidate: true })}
                    >
                      {status}
                    </MenuItem>
                  ))}
                </Select>
              )}
            />
          )}
        />
        <FieldWrapper
          fieldId={'stage'}
          label="Stage"
          error={!!errors?.stage}
          errorMessage={errors?.stage?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={`stage`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Select
                  inputRef={ref}
                  value={value ?? getApplicationStageDefault(statusValue)}
                  defaultValue={data?.stage}
                  error={error}
                  onChange={(e) => {
                    onChange(e.target.value);
                  }}
                  {...field}
                >
                  {EnablementApplicationStatusStageOptions[statusValue].map(
                    (stage: TypeOfNodifiEnumValuesApplicationStage) => (
                      <MenuItem key={stage} value={stage}>
                        {stage}
                      </MenuItem>
                    )
                  )}
                </Select>
              )}
            />
          )}
        />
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
      </Stack>
    </BaseDialog>
  );
};
