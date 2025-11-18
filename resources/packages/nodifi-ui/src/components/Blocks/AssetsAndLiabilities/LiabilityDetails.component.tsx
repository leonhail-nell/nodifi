import { Autocomplete, Button, Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { NodifiEnumValuesFinancialInstitution } from '@nodifi/types';
import { useEffect } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { useLocation } from 'react-router-dom';
import { expensesFrequencyOptions } from '../../../constants';
import { AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';
import { AssetAndLiabilityFormProps } from './AssetAndLiabilityForm.component';

type LiabilityDetailsProps = {
  liability: NonNullable<AssetAndLiabilityFormProps['liability']>;
  onRemoveLiability: () => void;
  showRemove?: boolean;
  hideToBePaidOut?: boolean;
};

export const LiabilityDetails = ({
  liability,
  onRemoveLiability,
  showRemove = true,
  hideToBePaidOut = false,
}: LiabilityDetailsProps) => {
  const location = useLocation();
  const {
    control,
    formState: { errors },
    register,
    watch,
    setValue,
  } = useFormContext<AssetsAndLiabilitiesAssetAndLiabilityFormSchemaType>();

  const financialInstitution = watch('liability.financialInstitution');

  useEffect(() => {
    if (!location.state) return;

    setValue('liability.financialInstitution', location.state.financialInstitution);
    setValue('liability.otherInstitution', location.state.otherInstitution);
    setValue('liability.amountOwing', location.state.amount);
  }, [location, setValue]);

  return (
    <>
      <Stack direction={'row'} justifyContent={'space-between'}>
        <Typography variant={'h6'}>{t(`kinds:${liability}`)}</Typography>

        {showRemove && (
          <Button variant={'text'} color={'error'} onClick={onRemoveLiability}>
            Remove
          </Button>
        )}
      </Stack>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Amount Owing'}
          fieldId={'amountOwing'}
          error={!!errors.liability?.amountOwing}
          errorMessage={errors.liability?.amountOwing?.message}
          renderField={(error) => (
            <CurrencyField
              id={'amountOwing'}
              control={control}
              error={error}
              name={'liability.amountOwing'}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Amount Financed'}
          fieldId={'amountFinanced'}
          error={!!errors.liability?.amountFinanced}
          errorMessage={errors.liability?.amountFinanced?.message}
          renderField={(error) => (
            <CurrencyField
              id={'amountFinanced'}
              control={control}
              error={error}
              name={'liability.amountFinanced'}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Financial Institution'}
          fieldId={'financialInstitution'}
          error={!!errors.liability?.financialInstitution}
          errorMessage={errors.liability?.financialInstitution?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={'liability.financialInstitution'}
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
            error={!!errors.liability?.otherInstitution}
            errorMessage={errors.liability?.otherInstitution?.message}
            renderField={() => (
              <TextField
                id={'otherInstitution'}
                {...register('liability.otherInstitution', { shouldUnregister: true })}
              />
            )}
          />
        )}

        {!hideToBePaidOut && (
          <FieldWrapper
            fieldId={'toBePaidOut'}
            label={'To Be Paid Out?'}
            error={!!errors.liability?.toBePaidOut}
            errorMessage={errors.liability?.toBePaidOut?.message}
            renderField={() => (
              <ToggleButtonField
                id={'toBePaidOut'}
                name={'liability.toBePaidOut'}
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
        )}

        <FieldWrapper
          label={'Payment Amount'}
          fieldId={'paymentAmount'}
          error={!!errors.liability?.paymentAmount}
          errorMessage={errors.liability?.paymentAmount?.message}
          renderField={(error) => (
            <CurrencyField
              id={'paymentAmount'}
              control={control}
              error={error}
              name={'liability.paymentAmount'}
              shouldUnregister
            />
          )}
        />

        <FieldWrapper
          label={'Payment Frequency'}
          fieldId={'paymentFrequency'}
          error={!!errors.liability?.paymentFrequency}
          errorMessage={errors.liability?.paymentFrequency?.message}
          renderField={(error) => (
            <Controller
              shouldUnregister
              control={control}
              name={'liability.paymentFrequency'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'paymentFrequency'}
                  onChange={(_, data) => {
                    onChange(data ?? null);
                  }}
                  value={value ?? null}
                  isOptionEqualToValue={(option, value) => option === value}
                  options={expensesFrequencyOptions.map((o) => o.value)}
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
