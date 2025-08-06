import { zodResolver } from '@hookform/resolvers/zod';
import { Autocomplete, Button, Stack, TextField, ToggleButton } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsApplicationFormType, TypeOfEnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useCallback } from 'react';
import { Controller, useForm, useWatch } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';
import { productTypeOptionsForApplication } from '../../constants';
import { useAccessibleUsers, useCreateApplication, useCurrentUser } from '../../hooks';
import { useNotifications } from '../../providers';
import { createApplicationSchema, CreateApplicationSchemaType } from '../../schemas';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

export const CreateApplicationForm = () => {
  const { data: currentUser } = useCurrentUser();
  const { mutate: createApplication, isPending } = useCreateApplication();
  const { data: assignees, isFetching: isFetchingAssignees } = useAccessibleUsers({ canOwnApplications: true });
  const { addNotification } = useNotifications();
  const navigate = useNavigate();

  const methods = useForm<CreateApplicationSchemaType>({
    resolver: zodResolver(createApplicationSchema),
    defaultValues: {
      assignTo: currentUser?.user?.id,
      applicationType: EnumsApplicationsApplicationFormType.Individual,
      isForBusiness: false,
      productType: null,
    },
    mode: 'onChange',
  });

  const {
    handleSubmit,
    formState: { errors, isValid },
    control,
  } = methods;

  const [applicationType, isForBusiness] = useWatch({ control, name: ['applicationType', 'isForBusiness'] });

  const handleSubmitForm = useCallback(async () => {
    handleSubmit((data) => {
      createApplication(data, {
        onSuccess: (application) => navigate(`/v2/applications/${application.guid}`),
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
            render={({ field: { ref, onChange, value, ...field } }) => {
              if (!value && assignees && assignees?.length > 0) {
                onChange(assignees.find((assignee) => assignee.id === currentUser?.user?.id)?.id || null);
              }

              return (
                <Autocomplete
                  id={'assignTo'}
                  noOptionsText={'No assignees found'}
                  getOptionLabel={(option) => option?.name || ''}
                  disabled={isFetchingAssignees}
                  loading={isFetchingAssignees}
                  onChange={(_, data) => {
                    onChange(data?.id || null);
                  }}
                  value={assignees?.find((option) => option.id === value) || null}
                  options={assignees || []}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              );
            }}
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
              defaultValue={productTypeOptionsForApplication(applicationType, isForBusiness)?.[0]?.value || null}
              render={({ field: { ref, onChange, value, ...field } }) => {
                const options = productTypeOptionsForApplication(applicationType, isForBusiness);

                if (!value && options?.length > 0) {
                  onChange(options[0].value);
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
                    value={options?.find((option) => option.value === value) || null}
                    options={productTypeOptionsForApplication(applicationType, isForBusiness)}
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
          disabled={isPending || !isValid}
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
