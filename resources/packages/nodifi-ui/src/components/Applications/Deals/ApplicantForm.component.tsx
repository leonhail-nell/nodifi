import { Stack, TextField, Typography } from '@mui/material';
import { EnumsApplicationsApplicationFormType, TypeOfEnumsApplicationsApplicationFormType } from '@nodifi/types';
import { SelectIndividualField } from '@nodifi/ui/src/components/Forms/SelectIndividualField.component';
import { SelectOrganisationField } from '@nodifi/ui/src/components/Forms/SelectOrganisationField.coponent';
import { useMemo } from 'react';
import { Control, Controller, FieldErrors, UseFormRegister, UseFormSetValue, useWatch } from 'react-hook-form';
import { useDebounce, useGetDuplicateIndividuals, useGetIndividual, useGetOrganisation } from '../../../hooks';
import { CreateDealSchemaType } from '../../../schemas/CreateDeal.schema';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { DuplicateRecordsFound } from './DuplicateRecordsFound.component';
import { IndividualContactDetails } from './IndividualContactDetails.component';
import { NewContactForm } from './NewContactForm.component';
import { NewOrganisationForm } from './NewOrganisationForm.component';
import { OrganisationContactDetails } from './OrganisationContactDetails.component';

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
  const newIndividualFirstName = useWatch({ control, name: 'applicant.newIndividual.firstName' });
  const newIndividualLastName = useWatch({ control, name: 'applicant.newIndividual.lastName' });
  const newIndividualPhone = useWatch({ control, name: 'applicant.newIndividual.phone' });
  const newIndividualEmail = useWatch({ control, name: 'applicant.newIndividual.email' });

  const applicantId = useWatch({ control, name: 'applicant.id' });

  // Debounce the values to avoid excessive API calls
  const debouncedFirstName = useDebounce(newIndividualFirstName, 500);
  const debouncedLastName = useDebounce(newIndividualLastName, 500);
  const debouncedPhone = useDebounce(newIndividualPhone, 500);
  const debouncedEmail = useDebounce(newIndividualEmail, 500);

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

  const { data: individual, isFetching: isFetchingIndividual } = useGetIndividual(
    applicantId,
    !!(applicantId && isIndividual)
  );
  const { data: organisation, isFetching: isFetchingOrganisation } = useGetOrganisation(
    applicantId,
    !!(applicantId && (isBusiness || isCommercial))
  );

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
              return (
                <>
                  <FieldWrapper
                    fieldId="applicant.id"
                    label="Individual"
                    error={!!errors.applicant?.id}
                    errorMessage={errors.applicant?.id?.message}
                    renderField={(error) => (
                      <SelectIndividualField
                        {...field}
                        value={{ id: value ?? '', name: '' }}
                        displayCreateNew
                        onChange={(individual) => {
                          onChange(individual?.id ?? '');
                          setValue('applicant.isCreatingNew', false);
                          setValue('applicant.newIndividual', undefined);
                          setValue('applicant.duplicatesChecked', false);
                        }}
                        onCreateNew={() => {
                          setValue('applicant.id', '');
                          setValue('applicant.isCreatingNew', true);
                          setValue('applicant.duplicatesChecked', false);
                          setValue('applicant.newIndividual', {
                            firstName: '',
                            middleName: null,
                            lastName: '',
                            phone: null,
                            email: null,
                          });
                        }}
                        onClear={() => {
                          setValue('applicant.id', '');
                          setValue('applicant.isCreatingNew', undefined);
                          setValue('applicant.duplicatesChecked', undefined);
                          setValue('applicant.newIndividual', undefined);
                        }}
                        renderInput={(params) => <TextField {...params} error={!!error} inputRef={ref} />}
                      />
                    )}
                  />
                </>
              );
            }}
          />

          {isCreatingNew ? (
            <>
              <NewContactForm control={control} register={register} errors={errors} isSubmitting={isSubmitting} />
              {duplicateIndividuals && duplicateIndividuals.length > 0 && (
                <DuplicateRecordsFound duplicates={duplicateIndividuals} type="individual" control={control} />
              )}
            </>
          ) : (
            applicantId && (
              <IndividualContactDetails
                isLoading={isFetchingIndividual}
                phone={individual?.phone}
                email={individual?.email}
              />
            )
          )}
        </Stack>
      )}

      {(isBusiness || isCommercial) && (
        <Stack spacing={2}>
          <Typography variant="h3">Organisation</Typography>

          <Controller
            control={control}
            name="applicant.id"
            render={({ field: { ref, onChange, value, ...field } }) => {
              return (
                <>
                  <FieldWrapper
                    fieldId="applicant.id"
                    label="Organisation"
                    error={!!errors.applicant?.id}
                    errorMessage={errors.applicant?.id?.message}
                    renderField={(error) => (
                      <SelectOrganisationField
                        {...field}
                        value={value ?? ''}
                        displayCreateNew
                        onChange={(value) => {
                          onChange(value?.id ?? '');
                          setValue('applicant.isCreatingNew', false);
                          setValue('applicant.newOrganisation', undefined);
                        }}
                        onCreateNew={() => {
                          setValue('applicant.id', '');
                          setValue('applicant.isCreatingNew', true);
                          setValue('applicant.newOrganisation', {
                            entityType: null,
                            trustType: null,
                            abn: '',
                            legalName: '',
                            businessName: '',
                            duplicatesChecked: false,
                          });
                        }}
                        onClear={() => {
                          setValue('applicant.id', '');
                          setValue('applicant.isCreatingNew', undefined);
                          setValue('applicant.newOrganisation', undefined);
                        }}
                        renderInput={(params) => <TextField {...params} error={!!error} inputRef={ref} />}
                      />
                    )}
                  />
                </>
              );
            }}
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
            applicantId && (
              <OrganisationContactDetails
                isLoading={isFetchingOrganisation}
                legalName={organisation?.legalEntityName}
                businessName={organisation?.businessName}
                abn={organisation?.abn}
                acn={organisation?.acn}
              />
            )
          )}
        </Stack>
      )}
    </Stack>
  );
};
