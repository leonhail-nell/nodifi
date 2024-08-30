import { BaseDialog, FieldWrapper } from '@/components';
import { ApplicationType, Modal } from '@/constants';
import { useModal } from '@/hooks';
import { TypeOfNodifiEnumValuesApplicationType } from '@/types/enums';
import { getApplicationType } from '@/utils';
import { Alert, MenuItem, Select, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { useCallback } from 'react';
import { Controller, useForm } from 'react-hook-form';

export interface ChangeApplicationTypeDialogProps {
  applicationType?: TypeOfNodifiEnumValuesApplicationType;
  isCommercial: boolean;
  onSubmit: (data: { type: string; forBusiness: boolean }) => void;
}

export const ChangeApplicationTypeDialog = ({
  applicationType,
  isCommercial,
  onSubmit,
}: ChangeApplicationTypeDialogProps) => {
  const methods = useForm({
    defaultValues: {
      type: '',
      forBusiness: false,
    },
    mode: 'onChange',
    values: {
      type: getApplicationType(applicationType),
      forBusiness: isCommercial,
    },
  });

  const {
    handleSubmit,
    watch,
    formState: { errors },
    control,
    setValue,
  } = methods;

  const [, close, isOpen] = useModal(Modal.ChangeApplicationTypeDialog);

  const typeValue = watch('type');

  const handleApplicationTypeChange = useCallback(
    (value: string) => {
      if (value === ApplicationType.business) {
        setValue('forBusiness', true, {
          shouldValidate: true,
        });
      }
    },
    [setValue]
  );

  return (
    <BaseDialog
      title={'Change Application Type'}
      titleProps={{
        variant: 'h2',
      }}
      primaryAction={{
        text: 'Submit',
        onClick: handleSubmit(onSubmit),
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
      <FieldWrapper
        fieldId="applicationType"
        label="Application Type"
        error={!!errors?.type}
        errorMessage={errors?.type?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name={`type`}
            render={({ field: { ref, onChange, ...field } }) => (
              <Select
                inputRef={ref}
                error={error}
                {...field}
                onChange={(e) => {
                  onChange(e.target.value);
                  handleApplicationTypeChange(e.target.value);
                }}
              >
                {Object.values(ApplicationType).map((type) => (
                  <MenuItem key={type} value={type}>
                    {type}
                  </MenuItem>
                ))}
              </Select>
            )}
          />
        )}
      />

      {typeValue === ApplicationType.individual && (
        <FieldWrapper
          fieldId="forBusiness"
          label="Is this for at least 50% business use?"
          error={!!errors.forBusiness}
          errorMessage={errors.forBusiness?.message}
          renderField={() => (
            <Controller
              control={control}
              name="forBusiness"
              render={({ field: { onChange, value, ...field } }) => (
                <ToggleButtonGroup {...field} value={value} onChange={(_e, d) => onChange(d)} exclusive fullWidth>
                  <ToggleButton value={false} data-testid="business-no">
                    No
                  </ToggleButton>
                  <ToggleButton value={true} data-testid="business-yes">
                    Yes
                  </ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          )}
        />
      )}

      <Alert severity="warning">
        <Typography variant="body2">
          Warning. Changing to {typeValue} will remove the roles from the individuals on the application. These can be
          re-added by selecting an existing person.
        </Typography>
      </Alert>
    </BaseDialog>
  );
};
