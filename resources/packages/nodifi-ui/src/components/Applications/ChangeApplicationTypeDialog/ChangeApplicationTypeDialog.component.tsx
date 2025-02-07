import { BaseDialog, FieldWrapper, SetPeopleDialog, ToggleButtonField } from '@/components';
import { Modal } from '@/constants';
import { useChangeApplicationType, useGetApplicationType, useModal } from '@/hooks';
import { useNotifications } from '@/providers';
import { ChangeApplicationTypeSchemaType, SetPeopleSchemaType, changeApplicationTypeSchema } from '@/schemas';
import {
  EnumsApplicationsApplicationFormType,
  NodifiEnumValuesAppLoanType,
  NodifiEnumValuesLoanType,
} from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, MenuItem, Select, ToggleButton, Typography } from '@mui/material';
import { t } from 'i18next';
import { useCallback, useMemo } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

type ChangeApplicationTypeProps = {
  isMyCRMContext?: boolean;
  isCoPilot?: boolean;
  open: boolean;
};

export const ChangeApplicationTypeDialog = ({
  isMyCRMContext,
  isCoPilot,
  open = false,
}: ChangeApplicationTypeProps) => {
  const { application } = useParams();
  const navigate = useNavigate();
  const { data, isSuccess } = useGetApplicationType(application, open);
  const { addNotification } = useNotifications();
  const { mutate: changeApplicationType, isLoading } = useChangeApplicationType({
    onSuccess: () =>
      addNotification({
        title: `Changes have been saved.`,
        severity: 'success',
      }),
    onError: () =>
      addNotification({
        title: 'Error changing application type',
        severity: 'error',
      }),
  });

  const methods = useForm<ChangeApplicationTypeSchemaType>({
    resolver: zodResolver(changeApplicationTypeSchema),
    defaultValues: {
      type: EnumsApplicationsApplicationFormType.Business,
      loanType: NodifiEnumValuesLoanType.AssetFinance,
      isForBusinessUse: false,
    },
    mode: 'onChange',
    ...(isSuccess && data
      ? {
          values: {
            type: data.applicationFormType ?? EnumsApplicationsApplicationFormType.Business,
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
      if (value === EnumsApplicationsApplicationFormType.Business || isCoPilot) {
        setValue('isForBusinessUse', true, {
          shouldValidate: true,
        });
      }

      if (
        value === EnumsApplicationsApplicationFormType.Individual ||
        value === EnumsApplicationsApplicationFormType.Business
      ) {
        setValue('loanType', NodifiEnumValuesLoanType.AssetFinance);
      }
    },
    [isCoPilot, setValue]
  );

  const showWarning = useMemo(() => {
    const isSameApplicationType = data?.applicationFormType === typeValue;
    const isChangingBetweenBusinessAndCommercial =
      (data?.applicationFormType === EnumsApplicationsApplicationFormType.Business &&
        typeValue === EnumsApplicationsApplicationFormType.Commercial) ||
      (data?.applicationFormType === EnumsApplicationsApplicationFormType.Commercial &&
        typeValue === EnumsApplicationsApplicationFormType.Business);

    if (isSameApplicationType || isChangingBetweenBusinessAndCommercial) {
      return false;
    }

    return true;
  }, [data?.applicationFormType, typeValue]);

  const handleSubmitApplicationType = useCallback(
    (people?: SetPeopleSchemaType) => {
      handleSubmit((data) => {
        changeApplicationType(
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
            onSuccess: (_d, { data: { type } }) => {
              if (type === EnumsApplicationsApplicationFormType.Commercial) {
                navigate(`./entities`);
                return;
              }

              navigate('./loan-details');
            },
          }
        );
      })();
    },
    [handleSubmit, changeApplicationType, application, navigate]
  );

  const handleUpdateApplicationType = useCallback(() => {
    if (typeValue === EnumsApplicationsApplicationFormType.Individual) {
      openSetPeopleDialog();
    } else {
      handleSubmitApplicationType();
    }
  }, [typeValue, handleSubmitApplicationType, openSetPeopleDialog]);

  const applicationTypeOptions =
    isMyCRMContext || isCoPilot
      ? Object.values(EnumsApplicationsApplicationFormType).filter(
          (type) => type !== EnumsApplicationsApplicationFormType.Commercial
        )
      : Object.values(EnumsApplicationsApplicationFormType);

  return (
    <BaseDialog
      title={'Change Application Type'}
      primaryAction={{
        text: 'Update',
        onClick: handleUpdateApplicationType,
        buttonProps: {
          variant: 'contained',
          color: 'primary',
          loading: isLoading,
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
                data-testid="applicationType"
                error={error}
                {...field}
                onChange={(e) => {
                  onChange(e.target.value);
                  handleApplicationTypeChange(e.target.value);
                }}
              >
                {applicationTypeOptions.map((type) => (
                  <MenuItem key={type} value={type}>
                    {t(`applicationFormType.${type}`, { ns: 'changeApplicationTypeDialog' })}
                  </MenuItem>
                ))}
              </Select>
            )}
          />
        )}
      />
      {typeValue === EnumsApplicationsApplicationFormType.Individual && (
        <FieldWrapper
          fieldId="forBusiness"
          label="Is this for at least 50% business use?"
          error={!!errors.isForBusinessUse}
          errorMessage={errors.isForBusinessUse?.message}
          renderField={() => (
            <ToggleButtonField
              id={'isForBusinessUse'}
              name={'isForBusinessUse'}
              control={control}
              disabled={isCoPilot}
              exclusive
            >
              <ToggleButton value={true}>Yes</ToggleButton>
              <ToggleButton value={false}>No</ToggleButton>
            </ToggleButtonField>
          )}
        />
      )}
      {typeValue !== EnumsApplicationsApplicationFormType.Commercial && (
        <FieldWrapper
          fieldId="loanType"
          label="Loan Type"
          error={!!errors.loanType}
          errorMessage={errors.loanType?.message}
          renderField={() => (
            <ToggleButtonField id={'loanType'} name={'loanType'} control={control} exclusive>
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
            </ToggleButtonField>
          )}
        />
      )}
      {showWarning && (
        <Alert severity="warning">
          <Typography variant="body2">
            Warning. Changing to {t(`applicationFormType.${typeValue}`, { ns: 'changeApplicationTypeDialog' })} will
            remove the roles from the individuals on the application. These can be re-added by selecting an existing
            person.
          </Typography>
        </Alert>
      )}
      <SetPeopleDialog onSubmit={handleSubmitApplicationType} isForBusinessUse={isForBusinessUseValue} />
    </BaseDialog>
  );
};
