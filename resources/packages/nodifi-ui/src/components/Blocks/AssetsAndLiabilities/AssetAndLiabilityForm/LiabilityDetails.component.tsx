import { CurrencyField, FieldWrapper, LayoutGrid, ToggleButtonField } from '@/components';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '@/schemas';
import { NodifiEnumValuesFinancialInstitution, NodifiEnumValuesFrequency } from '@/types/enums';
import { Autocomplete, Button, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from 'i18next';
import { Controller, useFormContext } from 'react-hook-form';
import { AssetAndLiabilityFormProps } from './AssetAndLiabilityForm.component';

type LiabilityDetailsProps = {
  liability: NonNullable<AssetAndLiabilityFormProps['liability']>;
  onRemoveLiability: () => void;
};

export const LiabilityDetails = ({ liability, onRemoveLiability }: LiabilityDetailsProps) => {
  const {
    control,
    formState: { errors },
    register,
    watch,
  } = useFormContext<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>();

  const financialInstitution = watch('liabilityDetails.financialInstitution');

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
          error={!!errors.liabilityDetails?.amountOwing}
          errorMessage={errors.liabilityDetails?.amountOwing?.message}
          renderField={(error) => (
            <CurrencyField
              id={'amountOwing'}
              control={control}
              error={error}
              name={'liabilityDetails.amountOwing'}
              shouldUnregister
            />
          )}
        />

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
              shouldUnregister
            />
          )}
        />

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

        {financialInstitution === NodifiEnumValuesFinancialInstitution.Other && (
          <FieldWrapper
            label={'Other Institution'}
            fieldId={'otherInstitution'}
            error={!!errors.liabilityDetails?.otherInstitution}
            errorMessage={errors.liabilityDetails?.otherInstitution?.message}
            renderField={() => (
              <TextField
                id={'otherInstitution'}
                {...register('liabilityDetails.otherInstitution', { shouldUnregister: true })}
              />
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
          error={!!errors.liabilityDetails?.paymentAmount}
          errorMessage={errors.liabilityDetails?.paymentAmount?.message}
          renderField={(error) => (
            <CurrencyField
              id={'paymentAmount'}
              control={control}
              error={error}
              name={'liabilityDetails.paymentAmount'}
              shouldUnregister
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
    </>
  );
};
