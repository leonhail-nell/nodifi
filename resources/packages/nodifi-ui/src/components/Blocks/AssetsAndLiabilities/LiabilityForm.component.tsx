import {
  CheckButton,
  CheckButtonField,
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  PageActions,
  ToggleButtonField,
} from '@/components';
import { useApplicants } from '@/hooks';
import {
  NodifiEnumKindsLiability,
  NodifiEnumValuesFinancialInstitution,
  NodifiEnumValuesFrequency,
} from '@/types/enums';
import { itemDoesNotExist, itemExists } from '@/utils';
import { Autocomplete, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { useCallback, useEffect } from 'react';
import { Controller, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import { z } from 'zod';

type LiabilityFormProps = {
  kind: string;
  household?: boolean;
};

const liabilityFormSchema = z.object({
  assignTo: z.array(z.string()).min(1),
  liabilityDetails: z.object({
    description: z.string(),
    amountOwing: z.string(),
    creditLimit: z.string(),
    amountFinanced: z.string(),
    financialInstitution: z.string().nullable(),
    otherInstitution: z.string(),
    toBePaidOut: z.boolean().nullable(),
    paymentAmount: z.string(),
    paymentFrequency: z.string().nullable(),
  }),
});

type LiabilityFormSchemaType = z.infer<typeof liabilityFormSchema>;

export const LiabilityForm = ({ kind, household = false }: LiabilityFormProps) => {
  const { application } = useParams();
  const { data: applicants, isSuccess } = useApplicants(application);
  const navigate = useNavigate();

  const {
    register,
    control,
    setValue,
    watch,
    handleSubmit,
    formState: { errors },
  } = useForm<LiabilityFormSchemaType>({
    defaultValues: {
      assignTo: [],
      liabilityDetails: {
        description: '',
        amountOwing: '',
        creditLimit: '',
        amountFinanced: '',
        financialInstitution: null,
        otherInstitution: '',
        toBePaidOut: null,
        paymentAmount: '',
        paymentFrequency: null,
      },
    },
  });

  const handleSave = useCallback(() => {
    //TODO: add liability kind to payload', kind
    handleSubmit(
      (data) => console.log('Success!', data),
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit]);

  const financialInstitution = watch('liabilityDetails.financialInstitution');

  const showAssignTo = applicants && applicants.length > 1;

  useEffect(() => {
    if (isSuccess && household) {
      setValue(
        'assignTo',
        applicants.map((applicant) => applicant.entity.id)
      );
    }
  }, [applicants, household, isSuccess, setValue]);

  return (
    <Stack height={'100%'}>
      <Stack flex={1}>
        {showAssignTo && (
          <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              label="Assigned to"
              fieldId="assignedTo"
              error={!!errors.assignTo}
              errorMessage={errors.assignTo?.message}
              renderField={() => (
                <CheckButtonField control={control} name={'assignTo'}>
                  {applicants.map((applicant) => (
                    <CheckButton
                      fullWidth
                      key={applicant.entity.id}
                      title={applicant.entity.name}
                      subtitle={applicant.kind.name}
                      value={applicant.entity.id}
                    />
                  ))}
                </CheckButtonField>
              )}
            />
          </LayoutGrid>
        )}

        <Stack spacing={1}>
          <Typography variant={'h3'}>Liability Details</Typography>

          <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
            {itemExists([NodifiEnumKindsLiability.OtherLoan, NodifiEnumKindsLiability.OtherLiability], kind) && (
              <FieldWrapper
                label={'Description'}
                fieldId={'description'}
                error={!!errors.liabilityDetails?.description}
                errorMessage={errors.liabilityDetails?.description?.message}
                renderField={(error) => (
                  <TextField id={'description'} {...register('liabilityDetails.description')} error={error} />
                )}
              />
            )}

            <FieldWrapper
              label={'Amount Owing'}
              fieldId={'amountOwing'}
              error={!!errors.liabilityDetails?.amountOwing}
              errorMessage={errors.liabilityDetails?.amountOwing?.message}
              renderField={(error) => (
                <CurrencyField
                  id={'amountOwing'}
                  control={control}
                  error={error}
                  name={'liabilityDetails.amountOwing'}
                />
              )}
            />

            {itemExists(
              [
                NodifiEnumKindsLiability.CreditCard,
                NodifiEnumKindsLiability.FuelCard,
                NodifiEnumKindsLiability.LineOfCreditSecured,
                NodifiEnumKindsLiability.Overdraft,
                NodifiEnumKindsLiability.StoreCard,
              ],
              kind
            ) && (
              <FieldWrapper
                label={'Credit Limit'}
                fieldId={'creditLimit'}
                error={!!errors.liabilityDetails?.creditLimit}
                errorMessage={errors.liabilityDetails?.creditLimit?.message}
                renderField={(error) => (
                  <CurrencyField
                    id={'creditLimit'}
                    control={control}
                    error={error}
                    name={'liabilityDetails.creditLimit'}
                  />
                )}
              />
            )}

            {itemExists(
              [
                NodifiEnumKindsLiability.InterestFreeNoncard,
                NodifiEnumKindsLiability.LoanAsGuarantor,
                NodifiEnumKindsLiability.PayDayLoan,
                NodifiEnumKindsLiability.UnsecuredPersonalLoan,
                NodifiEnumKindsLiability.OtherLoan,
                NodifiEnumKindsLiability.OtherLiability,
              ],
              kind
            ) && (
              <FieldWrapper
                label={'Amount Financed'}
                fieldId={'amountFinanced'}
                error={!!errors.liabilityDetails?.amountFinanced}
                errorMessage={errors.liabilityDetails?.amountFinanced?.message}
                renderField={(error) => (
                  <CurrencyField
                    id={'amountFinanced'}
                    control={control}
                    error={error}
                    name={'liabilityDetails.amountFinanced'}
                  />
                )}
              />
            )}

            {itemDoesNotExist(
              [NodifiEnumKindsLiability.HECSHELP, NodifiEnumKindsLiability.OutstandingTaxation],
              kind
            ) && (
              <FieldWrapper
                label={'Financial Institution'}
                fieldId={'financialInstitution'}
                error={!!errors.liabilityDetails?.financialInstitution}
                errorMessage={errors.liabilityDetails?.financialInstitution?.message}
                renderField={(error) => (
                  <Controller
                    shouldUnregister
                    control={control}
                    name={'liabilityDetails.financialInstitution'}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={'financialInstitution'}
                        onChange={(_, data) => {
                          onChange(data ?? null);
                        }}
                        value={value ?? null}
                        isOptionEqualToValue={(option, value) => option === value}
                        options={Object.values(NodifiEnumValuesFinancialInstitution)}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            )}

            {itemDoesNotExist(
              [NodifiEnumKindsLiability.HECSHELP, NodifiEnumKindsLiability.OutstandingTaxation],
              kind
            ) &&
              financialInstitution === NodifiEnumValuesFinancialInstitution.Other && (
                <FieldWrapper
                  label={'Other Institution'}
                  fieldId={'otherInstitution'}
                  error={!!errors.liabilityDetails?.otherInstitution}
                  errorMessage={errors.liabilityDetails?.otherInstitution?.message}
                  renderField={() => (
                    <TextField id={'otherInstitution'} {...register('liabilityDetails.otherInstitution')} />
                  )}
                />
              )}

            <FieldWrapper
              fieldId={'toBePaidOut'}
              label={'To Be Paid Out?'}
              error={!!errors.liabilityDetails?.toBePaidOut}
              errorMessage={errors.liabilityDetails?.toBePaidOut?.message}
              renderField={() => (
                <ToggleButtonField
                  id={'toBePaidOut'}
                  name={'liabilityDetails.toBePaidOut'}
                  control={control}
                  exclusive
                  clearable
                >
                  <ToggleButton value={true}>Yes</ToggleButton>
                  <ToggleButton value={false}>No</ToggleButton>
                </ToggleButtonField>
              )}
            />

            <FieldWrapper
              label={'Payment Amount'}
              fieldId={'paymentAmount'}
              error={!!errors.liabilityDetails?.paymentAmount}
              errorMessage={errors.liabilityDetails?.paymentAmount?.message}
              renderField={(error) => (
                <CurrencyField
                  id={'paymentAmount'}
                  control={control}
                  error={error}
                  name={'liabilityDetails.paymentAmount'}
                />
              )}
            />

            <FieldWrapper
              label={'Payment Frequency'}
              fieldId={'paymentFrequency'}
              error={!!errors.liabilityDetails?.paymentFrequency}
              errorMessage={errors.liabilityDetails?.paymentFrequency?.message}
              renderField={(error) => (
                <Controller
                  shouldUnregister
                  control={control}
                  name={'liabilityDetails.paymentFrequency'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={'paymentFrequency'}
                      onChange={(_, data) => {
                        onChange(data ?? null);
                      }}
                      value={value ?? null}
                      isOptionEqualToValue={(option, value) => option === value}
                      options={Object.values(NodifiEnumValuesFrequency)}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </LayoutGrid>
        </Stack>
      </Stack>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../'),
        }}
      />
    </Stack>
  );
};
