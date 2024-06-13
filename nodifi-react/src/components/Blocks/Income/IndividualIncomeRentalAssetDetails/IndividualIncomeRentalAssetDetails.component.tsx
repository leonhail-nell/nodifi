import {
  CheckButton,
  CheckButtonField,
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  ToggleButtonField,
} from '@/components';
import { IndividualIncomeRentalAssetDetailsFormSchemaType } from '@/schemas';
import {
  NodifiEnumKindsLiability,
  NodifiEnumValuesFinancialInstitution,
  NodifiEnumValuesFrequency,
  TypeOfNodifiEnumKindsLiability,
} from '@/types/enums';
import { Add } from '@mui/icons-material';
import { Autocomplete, Button, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from 'i18next';
import { useState } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export type IndividualIncomeRentalAssetDetailsProps = {
  applicants?: App.ApplicationForms.RoleTree.Data.Responses.NodeData[];
};

export const IndividualIncomeRentalAssetDetails = ({ applicants = [] }: IndividualIncomeRentalAssetDetailsProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
  } = useFormContext<IndividualIncomeRentalAssetDetailsFormSchemaType>();
  const [liabilityKind, setLiabilityKind] = useState<Extract<TypeOfNodifiEnumKindsLiability, '13-19' | '13-20'> | ''>(
    ''
  );

  const financialInstitution = watch('individualIncomeRentalAssetDetails.liabilityDetails.financialInstitution');

  // TODO: Split rental income needs to get applicant and non-borrowing spouse from the application

  return (
    <Stack spacing={2}>
      <Stack spacing={1}>
        <Typography variant="h3">Asset Details</Typography>

        <Typography>Quickly split rental income shared across multiple individuals on this application.</Typography>
      </Stack>

      <LayoutGrid breakPoints={{ xs: 12, md: 6 }}>
        <FieldWrapper
          fieldId={'splitRentalIncome'}
          label={'Split Rental Income?'}
          renderField={() => (
            <CheckButtonField control={control} name={'individualIncomeRentalAssetDetails.assignedTo'}>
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

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, md: 3 }}>
        <FieldWrapper
          fieldId={'assetValue'}
          label={'Asset Value'}
          error={!!errors.individualIncomeRentalAssetDetails?.assetValue}
          errorMessage={errors.individualIncomeRentalAssetDetails?.assetValue?.message}
          renderField={() => (
            <CurrencyField control={control} name={'individualIncomeRentalAssetDetails.assetValue'} id={'assetValue'} />
          )}
        />

        <FieldWrapper
          fieldId={'ownedOutright'}
          label={'Is this property Owned Outright?'}
          error={!!errors.individualIncomeRentalAssetDetails?.ownedOutright}
          errorMessage={errors.individualIncomeRentalAssetDetails?.ownedOutright?.message}
          renderField={() => (
            <ToggleButtonField
              id={'ownedOutright'}
              name={'individualIncomeRentalAssetDetails.ownedOutright'}
              control={control}
              exclusive
              clearable
            >
              <ToggleButton value={true}>Yes</ToggleButton>
              <ToggleButton value={false}>No</ToggleButton>
            </ToggleButtonField>
          )}
        />
      </LayoutGrid>

      {liabilityKind ? (
        <Stack spacing={1}>
          <Typography variant={'h3'}>Liability Details</Typography>

          <Stack direction={'row'} justifyContent={'space-between'}>
            <Typography variant={'h6'}>{t(liabilityKind, { ns: 'kinds' })}</Typography>

            <Button variant={'text'} color={'error'} onClick={() => setLiabilityKind('')}>
              Remove
            </Button>
          </Stack>

          <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
            <FieldWrapper
              label={'Amount Owing'}
              fieldId={'amountOwing'}
              error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.amountOwing}
              errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.amountOwing?.message}
              renderField={(error) => (
                <CurrencyField
                  id={'amountOwing'}
                  control={control}
                  error={error}
                  name={'individualIncomeRentalAssetDetails.liabilityDetails.amountOwing'}
                />
              )}
            />

            <FieldWrapper
              label={'Amount Financed'}
              fieldId={'amountFinanced'}
              error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.amountFinanced}
              errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.amountFinanced?.message}
              renderField={(error) => (
                <CurrencyField
                  id={'amountFinanced'}
                  control={control}
                  error={error}
                  name={'individualIncomeRentalAssetDetails.liabilityDetails.amountFinanced'}
                />
              )}
            />

            <FieldWrapper
              label={'Financial Institution'}
              fieldId={'financialInstitution'}
              error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.financialInstitution}
              errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.financialInstitution?.message}
              renderField={(error) => (
                <Controller
                  shouldUnregister
                  control={control}
                  name={'individualIncomeRentalAssetDetails.liabilityDetails.financialInstitution'}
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

            {financialInstitution === NodifiEnumValuesFinancialInstitution.Other && (
              <FieldWrapper
                label={'Other Institution'}
                fieldId={'otherInstitution'}
                error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.otherInstitution}
                errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.otherInstitution?.message}
                renderField={() => (
                  <TextField
                    id={'otherInstitution'}
                    {...register('individualIncomeRentalAssetDetails.liabilityDetails.otherInstitution')}
                  />
                )}
              />
            )}

            <FieldWrapper
              fieldId={'toBePaidOut'}
              label={'To Be Paid Out?'}
              error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.toBePaidOut}
              errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.toBePaidOut?.message}
              renderField={() => (
                <ToggleButtonField
                  id={'toBePaidOut'}
                  name={'individualIncomeRentalAssetDetails.liabilityDetails.toBePaidOut'}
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
              error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.paymentAmount}
              errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.paymentAmount?.message}
              renderField={(error) => (
                <CurrencyField
                  id={'paymentAmount'}
                  control={control}
                  error={error}
                  name={'individualIncomeRentalAssetDetails.liabilityDetails.paymentAmount'}
                />
              )}
            />

            <FieldWrapper
              label={'Payment Frequency'}
              fieldId={'paymentFrequency'}
              error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.paymentFrequency}
              errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.paymentFrequency?.message}
              renderField={(error) => (
                <Controller
                  shouldUnregister
                  control={control}
                  name={'individualIncomeRentalAssetDetails.liabilityDetails.paymentFrequency'}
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
      ) : (
        <Stack spacing={2}>
          <Typography variant={'h3'}>Liability Details</Typography>

          <Typography>No linked liability.</Typography>

          <Stack direction={'row'} spacing={2}>
            <Button
              variant={'light'}
              startIcon={<Add />}
              onClick={() => setLiabilityKind(NodifiEnumKindsLiability.LineOfCreditSecured)}
            >
              {t(NodifiEnumKindsLiability.LineOfCreditSecured, { ns: 'kinds' })}
            </Button>

            <Button
              variant={'light'}
              startIcon={<Add />}
              onClick={() => setLiabilityKind(NodifiEnumKindsLiability.MortgageInvestment)}
            >
              {t(NodifiEnumKindsLiability.MortgageInvestment, { ns: 'kinds' })}
            </Button>
          </Stack>
        </Stack>
      )}
    </Stack>
  );
};
