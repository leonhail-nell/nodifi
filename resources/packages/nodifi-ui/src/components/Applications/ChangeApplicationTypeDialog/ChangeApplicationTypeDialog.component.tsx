import { BaseDialog, FieldWrapper, SetPeopleDialog } from '@/components';
import { Modal } from '@/constants';
import { useChangeApplicationType, useModal } from '@/hooks';
import { useGetApplicationType } from '@/hooks/Applications/useGetApplicationType';
import { useNotifications } from '@/providers';
import { ChangeApplicationTypeSchemaType, SetPeopleSchemaType, changeApplicationTypeSchema } from '@/schemas';
import { NodifiEnumApplicantType, NodifiEnumValuesAppLoanType, NodifiEnumValuesLoanType } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, MenuItem, Select, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { t } from 'i18next';
import { useCallback } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const ChangeApplicationTypeDialog = ({ open = false }: { open: boolean }) => {
  const { application } = useParams();
  const { data, isSuccess } = useGetApplicationType(application, open);
  const { addNotification } = useNotifications();
  const changeApplicationType = useChangeApplicationType();

  const methods = useForm<ChangeApplicationTypeSchemaType>({
    resolver: zodResolver(changeApplicationTypeSchema),
    defaultValues: {
      type: NodifiEnumApplicantType.Business,
      loanType: NodifiEnumValuesLoanType.AssetFinance,
      isForBusinessUse: false,
    },
    mode: 'onChange',
    ...(isSuccess && data
      ? {
          values: {
            type: data.type,
            loanType: data.loanType,
            isForBusinessUse: data.isForBusinessUse,
          },
        }
      : {}),
  });

  const {
    handleSubmit,
    watch,
    formState: { errors, isDirty },
    control,
    setValue,
  } = methods;

  const [, close, isOpen] = useModal(Modal.ChangeApplicationTypeDialog);
  const [openSetPeopleDialog] = useModal(Modal.SetPeopleDialog);

  const typeValue = watch('type');
  const isForBusinessUseValue = watch('isForBusinessUse');

  const handleApplicationTypeChange = useCallback(
    (value: string | null) => {
      if (value === NodifiEnumApplicantType.Business) {
        setValue('isForBusinessUse', true, {
          shouldValidate: true,
        });
      }
    },
    [setValue]
  );

  const handleSubmitApplicationType = useCallback(
    (people?: SetPeopleSchemaType) => {
      handleSubmit((data) => {
        changeApplicationType.mutate(
          {
            application,
            data: {
              type: data.type,
              loanType: data.loanType,
              isForBusinessUse: data.isForBusinessUse,
              ...(people ? people : {}),
            },
          },
          {
            onSuccess: () => {
              addNotification({
                title: `Changes have been saved.`,
                severity: 'success',
              });
            },
            onError: () => {
              addNotification({
                title: 'Error changing application type',
                severity: 'error',
              });
            },
          }
        );
      })();
      close();
    },
    [application, changeApplicationType, addNotification, handleSubmit, close]
  );

  const handleUpdateApplicationType = useCallback(() => {
    typeValue === NodifiEnumApplicantType.Business ? handleSubmitApplicationType() : openSetPeopleDialog();
  }, [typeValue, handleSubmitApplicationType, openSetPeopleDialog]);

  return (
    <BaseDialog
      title={'Change Application Type'}
      primaryAction={{
        text: 'Update',
        onClick: handleUpdateApplicationType,
        buttonProps: {
          variant: 'contained',
          color: 'primary',
          loading: changeApplicationType.isLoading,
          disabled: !isDirty,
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
                {Object.values(NodifiEnumApplicantType).map((type) => (
                  <MenuItem key={type} value={type}>
                    {t(type, { ns: 'applicantType' })}
                  </MenuItem>
                ))}
              </Select>
            )}
          />
        )}
      />

      {typeValue === NodifiEnumApplicantType.Person && (
        <FieldWrapper
          fieldId="forBusiness"
          label="Is this for at least 50% business use?"
          error={!!errors.isForBusinessUse}
          errorMessage={errors.isForBusinessUse?.message}
          renderField={() => (
            <Controller
              control={control}
              name="isForBusinessUse"
              render={({ field: { onChange, value, ...field } }) => (
                <ToggleButtonGroup {...field} value={value} onChange={(_, d) => onChange(d)} exclusive fullWidth>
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

      <FieldWrapper
        fieldId="loanType"
        label="Loan Type"
        error={!!errors.loanType}
        errorMessage={errors.loanType?.message}
        renderField={() => (
          <Controller
            control={control}
            name="loanType"
            render={({ field: { onChange, value, ...field } }) => (
              <ToggleButtonGroup {...field} value={value} onChange={(_, d) => onChange(d)} exclusive fullWidth>
                <ToggleButton value={NodifiEnumValuesLoanType.AssetFinance}>
                  {isForBusinessUseValue
                    ? t(NodifiEnumValuesAppLoanType.CommercialAsset, { ns: 'appLoanType' })
                    : t(NodifiEnumValuesAppLoanType.ConsumerAsset, { ns: 'appLoanType' })}
                </ToggleButton>
                <ToggleButton value={NodifiEnumValuesLoanType.Unsecured}>
                  {isForBusinessUseValue
                    ? t(NodifiEnumValuesAppLoanType.BusinessFunding, { ns: 'appLoanType' })
                    : t(NodifiEnumValuesAppLoanType.PersonalLoan, { ns: 'appLoanType' })}
                </ToggleButton>
              </ToggleButtonGroup>
            )}
          />
        )}
      />

      <Alert severity="warning">
        <Typography variant="body2">
          Warning. Changing to {typeValue} will remove the roles from the individuals on the application. These can be
          re-added by selecting an existing person.
        </Typography>
      </Alert>
      <SetPeopleDialog onSubmit={handleSubmitApplicationType} />
    </BaseDialog>
  );
};
