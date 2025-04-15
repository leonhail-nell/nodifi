import { Autocomplete, Button, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumValuesFinancialInstitution, TypeOfNodifiEnumKindsLiability } from '@nodifi/types';
import { Controller, useFormContext } from 'react-hook-form';
import { incomeFrequencyOptions } from '../../../constants';
import { IndividualIncomeRentalAssetDetailsFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

type AddRentalIncomeLiabilityDetailsProps = {
  liability: TypeOfNodifiEnumKindsLiability;
  index: number;
  onRemoveLiability: () => void;
};

export const AddRentalIncomeFormLiabilityDetails = ({
  liability,
  index,
  onRemoveLiability,
}: AddRentalIncomeLiabilityDetailsProps) => {
  const {
    control,
    formState: { errors },
    register,
    watch,
  } = useFormContext<IndividualIncomeRentalAssetDetailsFormSchemaType>();

  const financialInstitution = watch(
    `individualIncomeRentalAssetDetails.liabilityDetails.${index}.financialInstitution`
  );

  return (
    <>
      <Stack direction={'row'} justifyContent={'space-between'}>
        <Typography variant={'h6'}>{t(liability, { ns: 'kinds' })}</Typography>

        <Button variant={'text'} color={'error'} onClick={onRemoveLiability}>
          Remove
        </Button>
      </Stack>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Amount Owing'}
          fieldId={'amountOwing'}
          error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.amountOwing}
          errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.amountOwing?.message}
          renderField={(error) => (
            <CurrencyField
              id={'amountOwing'}
              control={control}
              error={error}
              name={`individualIncomeRentalAssetDetails.liabilityDetails.${index}.amountOwing`}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Amount Financed'}
          fieldId={'amountFinanced'}
          error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.amountFinanced}
          errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.amountFinanced?.message}
          renderField={(error) => (
            <CurrencyField
              id={'amountFinanced'}
              control={control}
              error={error}
              name={`individualIncomeRentalAssetDetails.liabilityDetails.${index}.amountFinanced`}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Financial Institution'}
          fieldId={'financialInstitution'}
          error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.financialInstitution}
          errorMessage={
            errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.financialInstitution?.message
          }
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={`individualIncomeRentalAssetDetails.liabilityDetails.${index}.financialInstitution`}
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
            error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.otherInstitution}
            errorMessage={
              errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.otherInstitution?.message
            }
            renderField={() => (
              <TextField
                id={'otherInstitution'}
                {...register(`individualIncomeRentalAssetDetails.liabilityDetails.${index}.otherInstitution`)}
              />
            )}
          />
        )}

        <FieldWrapper
          fieldId={'toBePaidOut'}
          label={'To Be Paid Out?'}
          error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.toBePaidOut}
          errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.toBePaidOut?.message}
          renderField={() => (
            <ToggleButtonField
              id={'toBePaidOut'}
              name={`individualIncomeRentalAssetDetails.liabilityDetails.${index}.toBePaidOut`}
              control={control}
              shouldUnregister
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
          error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.paymentAmount}
          errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.paymentAmount?.message}
          renderField={(error) => (
            <CurrencyField
              id={'paymentAmount'}
              control={control}
              error={error}
              name={`individualIncomeRentalAssetDetails.liabilityDetails.${index}.paymentAmount`}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Payment Frequency'}
          fieldId={'paymentFrequency'}
          error={!!errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.paymentFrequency}
          errorMessage={errors.individualIncomeRentalAssetDetails?.liabilityDetails?.[index]?.paymentFrequency?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={`individualIncomeRentalAssetDetails.liabilityDetails.${index}.paymentFrequency`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'paymentFrequency'}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={incomeFrequencyOptions.map((o) => o.value)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </LayoutGrid>
    </>
  );
};
