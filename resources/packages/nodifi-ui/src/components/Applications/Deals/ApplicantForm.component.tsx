import { Stack, TextField, Typography } from '@mui/material';
import { CrmEnumsEntityType, EnumsApplicationsApplicationFormType } from '@nodifi/types';
import { SelectIndividualField } from '@nodifi/ui/src/components/Forms/SelectIndividualField.component';
import { SelectOrganisationField } from '@nodifi/ui/src/components/Forms/SelectOrganisationField.coponent';
import { formatAbnAcn, formatPhoneWithPattern } from '@nodifi/utils';
import { useEffect, useMemo } from 'react';
import { Control, Controller, FieldErrors, UseFormRegister, UseFormSetValue, useWatch } from 'react-hook-form';
import {
  useDebounce,
  useGetDuplicateIndividuals,
  useGetDuplicateOrganisations,
  useGetIndividual,
  useGetOrganisation,
} from '../../../hooks';
import { CreateDealSchemaType } from '../../../schemas/CreateDeal.schema';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { DuplicateRecordsFound } from './DuplicateRecordsFound.component';
import { IndividualContactDetails } from './IndividualContactDetails.component';
import { NewIndividualForm } from './NewIndividualForm.component';
import { NewOrganisationForm } from './NewOrganisationForm.component';
import { OrganisationContactDetails } from './OrganisationContactDetails.component';

interface ApplicantFormProps {
  control: Control<CreateDealSchemaType>;
  register: UseFormRegister<CreateDealSchemaType>;
  setValue: UseFormSetValue<CreateDealSchemaType>;
  isSubmitting?: boolean;
  errors: FieldErrors<CreateDealSchemaType>;
}

export const ApplicantForm = ({ control, register, setValue, isSubmitting, errors }: ApplicantFormProps) => {
  const isCreatingNew = useWatch({ control, name: 'applicant.isCreatingNew' });
  const applicantType = useWatch({ control, name: 'applicant.type' });
  const applicantId = useWatch({ control, name: 'applicant.id' });
  const applicationType = useWatch({ control, name: 'applicationType' });
  const applicantName = useWatch({ control, name: 'applicant.name' });

  // Watch new contact form fields for duplicate detection
  const newIndividualFirstName = useWatch({ control, name: 'applicant.newIndividual.firstName' });
  const newIndividualLastName = useWatch({ control, name: 'applicant.newIndividual.lastName' });
  const newIndividualPhone = useWatch({ control, name: 'applicant.newIndividual.phone' });
  const newIndividualEmail = useWatch({ control, name: 'applicant.newIndividual.email' });

  const newOrganisationAbn = useWatch({ control, name: 'applicant.newOrganisation.abn' });
  const newOrganisationAcn = useWatch({ control, name: 'applicant.newOrganisation.acn' });
  const newOrganisationLegalName = useWatch({ control, name: 'applicant.newOrganisation.legalName' });
  const newOrganisationBusinessName = useWatch({ control, name: 'applicant.newOrganisation.businessName' });

  const debouncedFirstName = useDebounce(newIndividualFirstName, 500);
  const debouncedLastName = useDebounce(newIndividualLastName, 500);
  const debouncedPhone = useDebounce(newIndividualPhone, 500);
  const debouncedEmail = useDebounce(newIndividualEmail, 500);

  const debouncedAbn = useDebounce(newOrganisationAbn, 500);
  const debouncedAcn = useDebounce(newOrganisationAcn, 500);
  const debouncedLegalName = useDebounce(newOrganisationLegalName, 500);
  const debouncedBusinessName = useDebounce(newOrganisationBusinessName, 500);

  const isSoleTrader = useMemo(
    () =>
      applicationType === EnumsApplicationsApplicationFormType.Commercial &&
      applicantType === CrmEnumsEntityType.Individual,
    [applicantType, applicationType]
  );

  // Only query for duplicates when creating a new contact and when we
  // have enough data.
  const shouldCheckDuplicates = useMemo((): boolean => {
    return (
      !!isCreatingNew &&
      (!!((debouncedFirstName && debouncedLastName) || debouncedPhone || debouncedEmail) ||
        !!(debouncedAbn || debouncedAcn || debouncedLegalName || debouncedBusinessName))
    );
  }, [
    isCreatingNew,
    debouncedFirstName,
    debouncedLastName,
    debouncedPhone,
    debouncedEmail,
    debouncedAbn,
    debouncedAcn,
    debouncedLegalName,
    debouncedBusinessName,
  ]);

  const { data: duplicateIndividuals } = useGetDuplicateIndividuals(
    {
      firstName: debouncedFirstName,
      lastName: debouncedLastName,
      phone: debouncedPhone ?? undefined,
      email: debouncedEmail ?? undefined,
    },
    {
      enabled: shouldCheckDuplicates && applicantType === CrmEnumsEntityType.Individual,
      throwOnError: false,
    }
  );
  const { data: duplicateOrganisations } = useGetDuplicateOrganisations(
    {
      abn: debouncedAbn,
      acn: debouncedAcn,
      legalName: debouncedLegalName,
      businessName: debouncedBusinessName,
    },
    {
      enabled: shouldCheckDuplicates && applicantType === CrmEnumsEntityType.Organisation,
      throwOnError: false,
    }
  );

  const { data: individual, isFetching: isFetchingIndividual } = useGetIndividual(
    applicantId,
    !!(applicantId && applicantType === CrmEnumsEntityType.Individual)
  );
  const { data: organisation, isFetching: isFetchingOrganisation } = useGetOrganisation(
    applicantId,
    !!(applicantId && applicantType === CrmEnumsEntityType.Organisation)
  );

  useEffect(() => {
    setValue(
      'applicant.hasDuplicates',
      !!(shouldCheckDuplicates && (duplicateIndividuals?.length || duplicateOrganisations?.length))
    );

    setValue(
      'applicant.hasStrictDuplicates',
      !!(shouldCheckDuplicates && duplicateOrganisations?.filter((d) => d.isStrict).length)
    );
  }, [shouldCheckDuplicates, duplicateIndividuals, duplicateOrganisations, setValue]);

  return (
    <Stack spacing={2}>
      <Stack spacing={0.5}>
        <Typography variant="h3">Applicant</Typography>
        <Typography color="text.secondary">Select or create a contact to associate this application with.</Typography>
      </Stack>

      {applicantType === CrmEnumsEntityType.Individual && (
        <Stack spacing={1}>
          <Controller
            control={control}
            name="applicant.id"
            render={({ field: { ref, onChange, value, ...field } }) => {
              return (
                <>
                  <FieldWrapper
                    fieldId="applicant.id"
                    error={!!errors.applicant?.id}
                    errorMessage={errors.applicant?.id?.message}
                    renderField={(error) => (
                      <SelectIndividualField
                        {...field}
                        value={value ? { id: value ?? '', name: applicantName ?? '' } : null}
                        displayCreateNew
                        soleTraders={isSoleTrader}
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
                            isSoleTrader,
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
            <Stack spacing={2}>
              <NewIndividualForm control={control} register={register} errors={errors} isSubmitting={isSubmitting} />
              {duplicateIndividuals && duplicateIndividuals.length > 0 && (
                <DuplicateRecordsFound
                  duplicates={duplicateIndividuals.map((d) => ({
                    id: d.id,
                    name: d.name,
                    text1: d.email ?? '',
                    text2: formatPhoneWithPattern(d.phone ?? ''),
                  }))}
                  type="individual"
                  control={control}
                  errors={errors}
                />
              )}
            </Stack>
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

      {applicantType === CrmEnumsEntityType.Organisation && (
        <Stack spacing={1}>
          <Controller
            control={control}
            name="applicant.id"
            render={({ field: { ref, onChange, value, ...field } }) => {
              return (
                <>
                  <FieldWrapper
                    fieldId="applicant.id"
                    error={!!errors.applicant?.id}
                    errorMessage={errors.applicant?.id?.message}
                    renderField={(error) => (
                      <SelectOrganisationField
                        {...field}
                        value={value ? { id: value ?? '', name: applicantName ?? '' } : null}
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
                            acn: '',
                            legalName: '',
                            businessName: '',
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
            <Stack spacing={2}>
              <NewOrganisationForm
                control={control}
                register={register}
                setValue={setValue}
                errors={errors}
                isSubmitting={isSubmitting}
              />
              {duplicateOrganisations && duplicateOrganisations.length > 0 && (
                <DuplicateRecordsFound
                  duplicates={duplicateOrganisations.map((d) => ({
                    id: d.id,
                    name: d.name,
                    text1: d.abn ? 'ABN ' + formatAbnAcn(d.abn) : '',
                    text2: d.acn ? 'ACN ' + formatAbnAcn(d.acn) : '',
                  }))}
                  type="organisation"
                  control={control}
                  errors={errors}
                />
              )}
            </Stack>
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
