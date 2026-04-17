import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Button, Stack, TextField, ToggleButton } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsApplicationFormType, TypeOfEnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useIsFetching } from '@tanstack/react-query';
import { useCallback, useMemo } from 'react';
import { Controller, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router';
import { productTypeOptionsForApplication } from '../../constants';
import { useCreateApplication, useCurrentUser, useFeatureAccess } from '../../hooks';
import { useNotifications } from '../../providers';
import { createApplicationSchema, CreateApplicationSchemaType } from '../../schemas';
import { AccessibleUsersField } from '../Forms/AccessibleUsersField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

const CreateApplicationDefaultValues: CreateApplicationSchemaType = {
  assignTo: '',
  applicationType: EnumsApplicationsApplicationFormType.Individual,
  isForBusiness: false,
  productType: null,
};

export const CreateApplicationForm = () => {
  const { data: currentUser } = useCurrentUser();
  const { isAccessible } = useFeatureAccess();
  const { mutate: createApplication, isPending } = useCreateApplication();
  const isFetchingAssignees = Boolean(
    useIsFetching({
      queryKey: ['users', 'accessible-users'],
    })
  );
  const { addNotification } = useNotifications();
  const navigate = useNavigate();

  const methods = useForm<CreateApplicationSchemaType>({
    resolver: zodResolver(createApplicationSchema),
    defaultValues: CreateApplicationDefaultValues,
    mode: 'onChange',
    ...(currentUser && { values: { ...CreateApplicationDefaultValues, assignTo: currentUser?.user?.id } }),
  });

  const {
    handleSubmit,
    formState: { errors, isValid },
    control,
  } = methods;

  const [applicationType, isForBusiness] = useWatch({
    control,
    name: ['applicationType', 'isForBusiness'],
  });

  const productTypeOptions = useMemo(
    () =>
      productTypeOptionsForApplication(applicationType, isForBusiness, {
        commercialInvestmentEnabled: isAccessible('commercialInvestmentProduct'),
      }),
    [applicationType, isAccessible, isForBusiness]
  );

  const handleSubmitForm = useCallback(async () => {
    handleSubmit((data) => {
      createApplication(data, {
        onSuccess: (application) => navigate(`/applications/${application.guid}`),
        onError: () =>
          addNotification({
            title: 'Failed to create application',
            severity: 'error',
          }),
      });
    })();
  }, [handleSubmit, addNotification, createApplication, navigate]);

  return (
    <Stack spacing={2}>
      <FieldWrapper
        fieldId={'assignTo'}
        label={'Assign To'}
        renderField={(error) => (
          <Controller
            control={control}
            name={'assignTo'}
            render={({ field: { ref, onChange, ...field } }) => (
              <AccessibleUsersField
                {...field}
                onChange={(_, user) => onChange(user?.id)}
                renderInput={(params) => <TextField {...params} error={!!error} inputRef={ref} />}
                defaultSelectedUser={currentUser?.user || null}
                canOwnApplications
              />
            )}
          />
        )}
      />

      <FieldWrapper
        fieldId={'applicationType'}
        label={'Application Type'}
        renderField={(error) => (
          <Controller
            control={control}
            name={'applicationType'}
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id={'applicationType'}
                noOptionsText={'No application types found'}
                disabled={isFetchingAssignees}
                isOptionEqualToValue={(option, value) => option === value}
                getOptionLabel={(option) =>
                  t(`applicationFormType.${option as TypeOfEnumsApplicationsApplicationFormType}`, {
                    ns: 'changeApplicationTypeDialog',
                  })
                }
                onChange={(_, data) => {
                  onChange(data || null);
                }}
                value={Object.values(EnumsApplicationsApplicationFormType).find((option) => option === value) ?? null}
                options={Object.values(EnumsApplicationsApplicationFormType)}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />

      {applicationType === EnumsApplicationsApplicationFormType.Individual && (
        <FieldWrapper
          fieldId={'isForBusiness'}
          label={'Is this for at least 50% business use?'}
          error={!!errors.isForBusiness}
          errorMessage={errors.isForBusiness?.message}
          renderField={() => (
            <ToggleButtonField id={'isForBusiness'} name={'isForBusiness'} control={control} exclusive>
              <ToggleButton value={false}>No</ToggleButton>
              <ToggleButton value={true}>Yes</ToggleButton>
            </ToggleButtonField>
          )}
        />
      )}

      {applicationType !== EnumsApplicationsApplicationFormType.Commercial && (
        <FieldWrapper
          fieldId={'productType'}
          label={'Product Type'}
          renderField={(error) => (
            <Controller
              control={control}
              name={'productType'}
              defaultValue={productTypeOptions?.[0]?.value || null}
              render={({ field: { ref, onChange, value, ...field } }) => {
                if (!value && productTypeOptions?.length > 0) {
                  onChange(productTypeOptions[0].value);
                }

                return (
                  <Autocomplete
                    id={'productType'}
                    noOptionsText={'No product types found'}
                    disabled={isFetchingAssignees}
                    getOptionLabel={(option) => option?.label || ''}
                    isOptionEqualToValue={(option, value) => option === value}
                    onChange={(_, data) => {
                      onChange(data?.value || null);
                    }}
                    value={productTypeOptions?.find((option) => option.value === value) || null}
                    options={productTypeOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                );
              }}
            />
          )}
        />
      )}

      <Stack direction={'row'} spacing={2} justifyContent={'flex-end'} borderTop={1} borderColor={'grey.300'} pt={2}>
        <Button
          onClick={handleSubmitForm}
          disabled={isPending || isFetchingAssignees || !isValid}
          loading={isPending}
          variant={'contained'}
          color={'primary'}
        >
          Create Application
        </Button>
      </Stack>
    </Stack>
  );
};
