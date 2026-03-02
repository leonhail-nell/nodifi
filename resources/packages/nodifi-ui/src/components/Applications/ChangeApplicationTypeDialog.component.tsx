import { zodResolver } from '@hookform/resolvers/zod';
import { Alert, MenuItem, Select, ToggleButton, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { applications as paths } from '@nodifi/paths/shared/applications.paths';
import { EnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useCallback, useMemo } from 'react';
import { Controller, useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';
import { Modal } from '../../constants';
import { useChangeApplicationType, useGetApplicationType, useModal } from '../../hooks';
import { useNotifications } from '../../providers';
import { changeApplicationTypeSchema, ChangeApplicationTypeSchemaType, SetPeopleSchemaType } from '../../schemas';
import { BaseDialog } from '../common/BaseDialog/BaseDialog.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';
import { SetPeopleDialog } from './SetPeopleDialog.component';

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
  const { mutate: changeApplicationType, isPending } = useChangeApplicationType({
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
      isForBusinessUse: false,
    },
    mode: 'onBlur',
    ...(isSuccess && data
      ? {
          values: {
            type: data.applicationFormType ?? EnumsApplicationsApplicationFormType.Business,
            isForBusinessUse: data.isForBusinessUse,
          },
        }
      : {}),
  });

  const {
    handleSubmit,
    formState: { errors, isDirty },
    control,
    setValue,
  } = methods;

  const [, close, isOpen] = useModal(Modal.ChangeApplicationTypeDialog);
  const [openSetPeopleDialog] = useModal(Modal.SetPeopleDialog);

  const [type, isForBusinessUseValue] = useWatch({
    control,
    name: ['type', 'isForBusinessUse'],
  });

  const handleApplicationTypeChange = useCallback(
    (value: string | null) => {
      if (value === EnumsApplicationsApplicationFormType.Business || isCoPilot) {
        setValue('isForBusinessUse', true, {
          shouldValidate: true,
        });
      }
    },
    [isCoPilot, setValue]
  );

  const showWarning = useMemo(() => {
    const isSameApplicationType = data?.applicationFormType === type;
    const isChangingBetweenBusinessAndCommercial =
      (data?.applicationFormType === EnumsApplicationsApplicationFormType.Business &&
        type === EnumsApplicationsApplicationFormType.Commercial) ||
      (data?.applicationFormType === EnumsApplicationsApplicationFormType.Commercial &&
        type === EnumsApplicationsApplicationFormType.Business);

    if (isSameApplicationType || isChangingBetweenBusinessAndCommercial) {
      return false;
    }

    return true;
  }, [data?.applicationFormType, type]);

  const handleSubmitApplicationType = useCallback(
    (people?: SetPeopleSchemaType) => {
      handleSubmit(
        (data) => {
          changeApplicationType(
            {
              application,
              data: {
                type: data.type,
                isForBusinessUse: data.isForBusinessUse,
                ...(people ? people : {}),
              },
            },
            {
              onSuccess: (_d, { data: { type } }) => {
                close();

                if (type === EnumsApplicationsApplicationFormType.Commercial) {
                  navigate(paths.applications.application.entities.href(application));
                  return;
                }

                navigate(paths.applications.application.loanDetails.href(application));
              },
            }
          );
        },
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [handleSubmit, changeApplicationType, application, navigate, close]
  );

  const handleUpdateApplicationType = useCallback(() => {
    if (type === EnumsApplicationsApplicationFormType.Individual) {
      openSetPeopleDialog();
    } else {
      handleSubmitApplicationType();
    }
  }, [type, handleSubmitApplicationType, openSetPeopleDialog]);

  const applicationTypeOptions =
    isMyCRMContext || isCoPilot
      ? Object.values(EnumsApplicationsApplicationFormType).filter(
          (type) => type !== EnumsApplicationsApplicationFormType.Commercial
        )
      : Object.values(EnumsApplicationsApplicationFormType);

  const changeApplicationWarning = useMemo(
    () =>
      type === EnumsApplicationsApplicationFormType.Commercial
        ? 'Warning. Changing to commercial will retain the primary applicant, any additional applicants can be re-added after converting.'
        : `Warning. Changing to ${t(`applicationFormType.${type}`, { ns: 'changeApplicationTypeDialog' })} will remove the roles from the individuals on the application. These can be re-added by selecting an existing person.`,
    [type]
  );

  return (
    <BaseDialog
      title={'Change Application Type'}
      primaryAction={{
        text: 'Update',
        onClick: handleUpdateApplicationType,
        buttonProps: {
          variant: 'contained',
          color: 'primary',
          loading: isPending,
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
      {type === EnumsApplicationsApplicationFormType.Individual && (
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
      {showWarning && (
        <Alert severity="warning">
          <Typography variant="body2">{changeApplicationWarning}</Typography>
        </Alert>
      )}
      <SetPeopleDialog onSubmit={handleSubmitApplicationType} isForBusinessUse={isForBusinessUseValue} />
    </BaseDialog>
  );
};
