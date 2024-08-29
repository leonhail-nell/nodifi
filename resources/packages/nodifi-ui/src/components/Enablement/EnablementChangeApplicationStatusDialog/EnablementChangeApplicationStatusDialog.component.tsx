import { BaseDialog, FieldWrapper } from '@/components';
import { EnablementApplicationStatusStageOptions, Modal } from '@/constants';
import { useModal } from '@/hooks';
import { EnablementChangeApplicationStatusDialogSchema, EnablementChangeApplicationStatusDialogType } from '@/schemas';
import {
  NodifiEnumValuesApplicationStatus,
  TypeOfNodifiEnumValuesApplicationStage,
  TypeOfNodifiEnumValuesApplicationStatus,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { MenuItem, Select, Stack } from '@mui/material';
import { useCallback } from 'react';
import { Controller, useForm } from 'react-hook-form';

export interface EnablementChangeApplicationStatusDialogProps {
  application: App.Data.Applications.ApplicationData;
  onSubmit: (data: {
    status: TypeOfNodifiEnumValuesApplicationStatus;
    stage: TypeOfNodifiEnumValuesApplicationStage;
  }) => void;
}

export const EnablementChangeApplicationStatusDialog = ({
  application,
  onSubmit,
}: EnablementChangeApplicationStatusDialogProps) => {
  const {
    formState: { errors },
    control,
    setValue,
    watch,
    handleSubmit,
  } = useForm<EnablementChangeApplicationStatusDialogType>({
    resolver: zodResolver(EnablementChangeApplicationStatusDialogSchema),
    defaultValues: {
      status: application.status,
      stage: application.stage,
    },
    mode: 'onChange',
  });

  const [, close, isOpen] = useModal(Modal.EnablementChangeApplicationStatusDialog);

  const statusValue = watch('status');

  const getApplicationStageDefault = useCallback(
    (value: TypeOfNodifiEnumValuesApplicationStatus): TypeOfNodifiEnumValuesApplicationStage =>
      EnablementApplicationStatusStageOptions[value][0],
    []
  );

  return (
    <BaseDialog
      title={'Change Application Status'}
      titleProps={{
        variant: 'h2',
      }}
      primaryAction={{
        text: 'Submit',
        onClick: () => handleSubmit(onSubmit)(),
        buttonProps: {
          variant: 'contained',
          color: 'primary',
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
                  defaultValue={application.status}
                  error={error}
                  {...field}
                  onChange={(e) => {
                    onChange(e.target.value);
                  }}
                >
                  {Object.values(NodifiEnumValuesApplicationStatus).map((status) => (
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
                  defaultValue={application.stage}
                  error={error}
                  onChange={(e) => {
                    onChange(e.target.value);
                  }}
                  {...field}
                >
                  {EnablementApplicationStatusStageOptions[statusValue].map((stage) => (
                    <MenuItem key={stage} value={stage}>
                      {stage}
                    </MenuItem>
                  ))}
                </Select>
              )}
            />
          )}
        />
      </Stack>
    </BaseDialog>
  );
};
