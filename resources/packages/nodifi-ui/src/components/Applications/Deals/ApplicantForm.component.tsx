import { Autocomplete, Stack, TextField, Typography } from '@mui/material';
import { EnumsApplicationsApplicationFormType, TypeOfEnumsApplicationsApplicationFormType } from '@nodifi/types';
import { useMemo } from 'react';
import { Control, Controller, FieldErrors, UseFormRegister, UseFormSetValue, useWatch } from 'react-hook-form';
import { useDebounce, useGetCrmOrganisations, useGetDuplicateIndividuals, useGetIndividuals } from '../../../hooks';
import { CreateDealSchemaType } from '../../../schemas/CreateDeal.schema';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { DuplicateRecordsFound } from './DuplicateRecordsFound.component';
import { IndividualContactDetails } from './IndividualContactDetails.component';
import { NewContactForm } from './NewContactForm.component';
import { NewOrganisationForm } from './NewOrganisationForm.component';
import { OrganisationContactDetails } from './OrganisationContactDetails.component';

// Special option to represent "Create New" in the autocomplete
const CREATE_NEW_OPTION = { id: '__CREATE_NEW__', name: '+ Create New' } as const;
type CreateNewOption = typeof CREATE_NEW_OPTION;
type IndividualOption = App.Crm.Individuals.Data.Responses.IndividualRowData | CreateNewOption;
type OrganisationOption = App.Crm.Organisations.Data.Responses.OrganisationRowData | CreateNewOption;

interface ApplicantFormProps {
  applicationType?: TypeOfEnumsApplicationsApplicationFormType;
  control: Control<CreateDealSchemaType>;
  register: UseFormRegister<CreateDealSchemaType>;
  setValue: UseFormSetValue<CreateDealSchemaType>;
  isSubmitting?: boolean;
  errors: FieldErrors<CreateDealSchemaType>;
}

export const ApplicantForm = ({
  applicationType,
  control,
  register,
  setValue,
  isSubmitting,
  errors,
}: ApplicantFormProps) => {
  const isIndividual = useMemo(
    () => applicationType === EnumsApplicationsApplicationFormType.Individual,
    [applicationType]
  );
  const isBusiness = useMemo(
    () => applicationType === EnumsApplicationsApplicationFormType.Business,
    [applicationType]
  );
  const isCommercial = useMemo(
    () => applicationType === EnumsApplicationsApplicationFormType.Commercial,
    [applicationType]
  );

  // Watch the isCreatingNew flag to show/hide the new contact form
  const isCreatingNew = useWatch({ control, name: 'applicant.isCreatingNew' });

  // Watch new contact form fields for duplicate detection
  const newContactFirstName = useWatch({ control, name: 'applicant.newContact.firstName' });
  const newContactLastName = useWatch({ control, name: 'applicant.newContact.lastName' });
  const newContactPhone = useWatch({ control, name: 'applicant.newContact.phone' });
  const newContactEmail = useWatch({ control, name: 'applicant.newContact.email' });

  // Debounce the values to avoid excessive API calls
  const debouncedFirstName = useDebounce(newContactFirstName, 500);
  const debouncedLastName = useDebounce(newContactLastName, 500);
  const debouncedPhone = useDebounce(newContactPhone, 500);
  const debouncedEmail = useDebounce(newContactEmail, 500);

  // Only query for duplicates when creating a new contact and have enough data
  const shouldCheckDuplicates = useMemo((): boolean => {
    return (
      isCreatingNew === true && Boolean((debouncedFirstName && debouncedLastName) || debouncedPhone || debouncedEmail)
    );
  }, [isCreatingNew, debouncedFirstName, debouncedLastName, debouncedPhone, debouncedEmail]);

  // Query for duplicate individuals when creating a new individual
  const { data: duplicateIndividuals } = useGetDuplicateIndividuals(
    {
      firstName: debouncedFirstName ?? undefined,
      lastName: debouncedLastName ?? undefined,
      phone: debouncedPhone ?? undefined,
      email: debouncedEmail ?? undefined,
    },
    {
      enabled: shouldCheckDuplicates && isIndividual,
      throwOnError: false,
    }
  );

  // Fetch individuals and organisations (non-archived)
  const { data: individuals } = useGetIndividuals({ showArchived: 0 });
  const { data: organisations } = useGetCrmOrganisations({ showArchived: 0 });

  // Add "Create New" option at the top of the individuals list
  const individualOptions = useMemo((): IndividualOption[] => {
    const options = individuals?.data ?? [];
    return [CREATE_NEW_OPTION, ...options];
  }, [individuals?.data]);

  // Add "Create New" option at the top of the organisations list
  const organisationOptions = useMemo((): OrganisationOption[] => {
    const options = organisations?.data ?? [];
    return [CREATE_NEW_OPTION, ...options];
  }, [organisations?.data]);

  return (
    <Stack spacing={3}>
      <Stack spacing={1}>
        <Typography variant="h3">Applicant</Typography>
        <Typography>Select a contact to associate this application with.</Typography>
      </Stack>

      {isIndividual && (
        <Stack spacing={2}>
          <Controller
            control={control}
            name="applicant.id"
            render={({ field: { ref, onChange, value, ...field } }) => {
              const selectedIndividual: IndividualOption | null =
                isCreatingNew === true ? CREATE_NEW_OPTION : (individuals?.data.find((i) => i.id === value) ?? null);
              return (
                <>
                  <FieldWrapper
                    fieldId="applicant.id"
                    label="Individual"
                    error={!!errors.applicant?.id}
                    errorMessage={errors.applicant?.id?.message}
                    renderField={(error, id) => (
                      <Autocomplete<IndividualOption>
                        id={id}
                        disabled={isSubmitting}
                        getOptionLabel={(option) => option.name || 'Unknown'}
                        onChange={(_, data) => {
                          if (data?.id === CREATE_NEW_OPTION.id) {
                            // User selected "Create New"
                            setValue('applicant.isCreatingNew', true);
                            setValue('applicant.id', '');
                            setValue('applicant.duplicatesChecked', false);
                            setValue('applicant.newContact', {
                              firstName: '',
                              middleName: null,
                              lastName: '',
                              phone: null,
                              email: null,
                            });
                          } else {
                            // User selected an existing individual
                            setValue('applicant.isCreatingNew', false);
                            setValue('applicant.newContact', undefined);
                            setValue('applicant.duplicatesChecked', false);
                            onChange(data?.id ?? '');
                          }
                        }}
                        value={selectedIndividual}
                        isOptionEqualToValue={(option, val) => option.id === val?.id}
                        options={individualOptions}
                        renderOption={(props, option) => (
                          <li
                            {...props}
                            key={option.id}
                            style={{
                              fontWeight: option.id === CREATE_NEW_OPTION.id ? 600 : 400,
                              color: option.id === CREATE_NEW_OPTION.id ? 'primary' : undefined,
                            }}
                          >
                            {option.name}
                          </li>
                        )}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                  {isCreatingNew ? (
                    <>
                      <NewContactForm
                        control={control}
                        register={register}
                        errors={errors}
                        isSubmitting={isSubmitting}
                      />
                      {duplicateIndividuals && duplicateIndividuals.length > 0 && (
                        <DuplicateRecordsFound duplicates={duplicateIndividuals} type="individual" control={control} />
                      )}
                    </>
                  ) : (
                    <IndividualContactDetails
                      individual={
                        selectedIndividual && selectedIndividual.id !== CREATE_NEW_OPTION.id
                          ? (selectedIndividual as App.Crm.Individuals.Data.Responses.IndividualRowData)
                          : null
                      }
                    />
                  )}
                </>
              );
            }}
          />
        </Stack>
      )}

      {(isBusiness || isCommercial) && (
        <Stack spacing={2}>
          <Typography variant="h3">Organisation</Typography>
          <Controller
            control={control}
            name="applicant.id"
            render={({ field: { ref, onChange, value, ...field } }) => {
              const selectedOrganisation: OrganisationOption | null =
                isCreatingNew === true
                  ? CREATE_NEW_OPTION
                  : (organisations?.data.find(
                      (o: App.Crm.Organisations.Data.Responses.OrganisationRowData) => o.id === value
                    ) ?? null);
              return (
                <>
                  <FieldWrapper
                    fieldId="applicant.id"
                    label="Organisation"
                    error={!!errors.applicant?.id}
                    errorMessage={errors.applicant?.id?.message}
                    renderField={(error, id) => (
                      <Autocomplete<OrganisationOption>
                        id={id}
                        disabled={isSubmitting}
                        getOptionLabel={(option) => option.name || 'Unknown'}
                        onChange={(_, data) => {
                          if (data?.id === CREATE_NEW_OPTION.id) {
                            // User selected "Create New" organisation
                            setValue('applicant.isCreatingNew', true);
                            setValue('applicant.id', '');
                            setValue('applicant.newContact', undefined);
                            setValue('applicant.newOrganisation', {
                              entityType: undefined as never,
                              trustType: null,
                              abn: '',
                              legalName: '',
                              businessName: '',
                              duplicatesChecked: false,
                            });
                          } else {
                            // User selected an existing organisation
                            setValue('applicant.isCreatingNew', false);
                            setValue('applicant.newOrganisation', undefined);
                            setValue('applicant.newContact', undefined);
                            onChange(data?.id ?? '');
                          }
                        }}
                        value={selectedOrganisation}
                        isOptionEqualToValue={(option, val) => option.id === val?.id}
                        options={organisationOptions}
                        renderOption={(props, option) => (
                          <li
                            {...props}
                            key={option.id}
                            style={{
                              fontWeight: option.id === CREATE_NEW_OPTION.id ? 600 : 400,
                              color: option.id === CREATE_NEW_OPTION.id ? 'primary' : undefined,
                            }}
                          >
                            {option.name}
                          </li>
                        )}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                  {isCreatingNew ? (
                    <NewOrganisationForm
                      control={control}
                      register={register}
                      setValue={setValue}
                      errors={errors}
                      isSubmitting={isSubmitting}
                    />
                  ) : (
                    <OrganisationContactDetails
                      organisation={
                        selectedOrganisation && selectedOrganisation.id !== CREATE_NEW_OPTION.id
                          ? (selectedOrganisation as App.Crm.Organisations.Data.Responses.OrganisationRowData)
                          : null
                      }
                    />
                  )}
                </>
              );
            }}
          />
        </Stack>
      )}

      {isBusiness && (
        <Stack spacing={2}>
          <Typography variant="h3">Primary Contact</Typography>
          <Controller
            control={control}
            name="primaryContactId"
            render={({ field: { ref, onChange, value, ...field } }) => {
              const selectedContact = individuals?.data.find((i) => i.id === value) ?? null;
              return (
                <>
                  <FieldWrapper
                    fieldId="primaryContactId"
                    label="Primary Contact"
                    error={!!errors.primaryContactId}
                    errorMessage={errors.primaryContactId?.message}
                    renderField={(error, id) => (
                      <Autocomplete
                        id={id}
                        disabled={isSubmitting}
                        getOptionLabel={(option) => option.name || 'Unknown'}
                        onChange={(_, data) => onChange(data?.id ?? null)}
                        value={selectedContact}
                        isOptionEqualToValue={(option, val) => option.id === val?.id}
                        options={individuals?.data ?? []}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                  <IndividualContactDetails individual={selectedContact} />
                </>
              );
            }}
          />
        </Stack>
      )}

      {isCommercial && (
        <Stack spacing={2}>
          <Typography variant="h3">Individual</Typography>
          <Typography variant="body2" color="textSecondary">
            Select an individual to associate with this commercial application.
          </Typography>
          <Controller
            control={control}
            name="primaryContactId"
            render={({ field: { ref, onChange, value, ...field } }) => {
              const selectedContact = individuals?.data.find((i) => i.id === value) ?? null;
              return (
                <>
                  <FieldWrapper
                    fieldId="primaryContactId"
                    label="Individual"
                    error={!!errors.primaryContactId}
                    errorMessage={errors.primaryContactId?.message}
                    renderField={(error, id) => (
                      <Autocomplete
                        id={id}
                        disabled={isSubmitting}
                        getOptionLabel={(option) => option.name || 'Unknown'}
                        onChange={(_, data) => onChange(data?.id ?? null)}
                        value={selectedContact}
                        isOptionEqualToValue={(option, val) => option.id === val?.id}
                        options={individuals?.data ?? []}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                  <IndividualContactDetails individual={selectedContact} />
                </>
              );
            }}
          />
        </Stack>
      )}
    </Stack>
  );
};
