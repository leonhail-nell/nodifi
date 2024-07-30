import { CurrencyField, FieldWrapper, MaskedNumberField, PercentageField, ToggleButtonField } from '@/components';
import {
  AmortisationCalculatorPaymentFrequencyOptions,
  AmortisationCalculatorType,
  AmortisationPaymentFrequencyOptionsType,
  PaymentFrequencyTermMap,
  PaymentTermsOptions,
  TypeOfAmortisationCalculatorType,
} from '@/constants';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { itemExists } from '@/utils';
import { Autocomplete, Box, InputAdornment, Stack, TextField, ToggleButton } from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import { useCallback } from 'react';
import { Control, Controller, FieldErrors, UseFormRegister, UseFormTrigger } from 'react-hook-form';

export const FinancialMethod = {
  Dollar: '$',
  Percentage: '%',
} as const;

export type TypeOfFinancialMethod = (typeof FinancialMethod)[keyof typeof FinancialMethod];

type AmortisationCalculatorLoanDetailsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  type: TypeOfAmortisationCalculatorType;
  register: UseFormRegister<AmortisationCalculatorFormSchemaType>;
  errors: FieldErrors<AmortisationCalculatorFormSchemaType>;
  trigger: UseFormTrigger<AmortisationCalculatorFormSchemaType>;
  paymentFrequency: AmortisationPaymentFrequencyOptionsType;
  balloonMethod: TypeOfFinancialMethod;
};

export const AmortisationCalculatorLoanDetails = ({
  control,
  type,
  errors,
  trigger,
  register,
  paymentFrequency,
  balloonMethod,
}: AmortisationCalculatorLoanDetailsProps) => {
  const wholesaleRateLabel = useCallback((type: TypeOfAmortisationCalculatorType) => {
    switch (type) {
      case AmortisationCalculatorType.ChattelMortgageSSA:
      case AmortisationCalculatorType.LeaseNovatedLease:
      case AmortisationCalculatorType.RentalOperatingLease:
      case AmortisationCalculatorType.InsurancePremiumFunding:
        return 'Wholesale Rate';
      case AmortisationCalculatorType.ConsumerLoan:
      case AmortisationCalculatorType.PersonalLoan:
        return 'Customer Rate';
    }
  }, []);

  return (
    <Box width={'100%'}>
      <Grid container columnSpacing={2}>
        {itemExists(
          [AmortisationCalculatorType.PersonalLoan, AmortisationCalculatorType.InsurancePremiumFunding],
          type
        ) && (
          <Grid xs={4}>
            <FieldWrapper
              fieldId={'requiredAmount'}
              label={'Required Amount'}
              renderField={(error, id) => (
                <CurrencyField
                  id={id}
                  control={control}
                  name={'requiredAmount'}
                  error={error}
                  decimalScale={2}
                  placeholder={'0.00'}
                />
              )}
            />
          </Grid>
        )}

        {itemExists(
          [AmortisationCalculatorType.PersonalLoan, AmortisationCalculatorType.InsurancePremiumFunding],
          type
        ) && (
          <Grid xs={8}>
            {itemExists([AmortisationCalculatorType.PersonalLoan], type) && (
              <FieldWrapper
                fieldId={'loanReason'}
                label={'Loan Reason'}
                renderField={(error, id) => <TextField id={id} error={error} {...register('loanReason')} />}
              />
            )}
          </Grid>
        )}

        <Grid xs={4}>
          <FieldWrapper
            fieldId={'wholesaleRate'}
            label={wholesaleRateLabel(type)}
            renderField={(error, id) => (
              <PercentageField id={id} control={control} name={'wholesaleRate'} error={error} />
            )}
          />
        </Grid>

        <Grid xs={4}>
          <FieldWrapper
            fieldId={'paymentFrequency'}
            label={'Payment Frequency'}
            renderField={(error, id) => (
              <Controller
                control={control}
                name={'paymentFrequency'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    onChange={(_, data) => {
                      onChange(data?.value ?? null);
                    }}
                    disableClearable
                    value={AmortisationCalculatorPaymentFrequencyOptions(type).find((o) => o.value === value)}
                    isOptionEqualToValue={(option, value) => option.value === value.value}
                    options={AmortisationCalculatorPaymentFrequencyOptions(type)}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </Grid>

        <Grid xs={4}>
          <FieldWrapper
            fieldId={'term'}
            label={'Term'}
            renderField={(error, id) => (
              <MaskedNumberField
                id={id}
                error={error}
                control={control}
                name={'term'}
                inputProps={{ style: { textAlign: 'right' } }}
                InputProps={{
                  endAdornment: (
                    <InputAdornment position={'end'}>{PaymentFrequencyTermMap[paymentFrequency]}</InputAdornment>
                  ),
                }}
              />
            )}
          />
        </Grid>

        <Grid xs={4}>
          <FieldWrapper
            fieldId={'paymentTerms'}
            label={'Payment Terms'}
            renderField={(error, id) => (
              <Controller
                control={control}
                name={'paymentTerms'}
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id={id}
                    disableClearable
                    onChange={(_, data) => {
                      onChange(data ?? null);
                    }}
                    value={PaymentTermsOptions.find((o) => o === value)}
                    isOptionEqualToValue={(option, value) => option === value}
                    options={PaymentTermsOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </Grid>

        {itemExists(
          [
            AmortisationCalculatorType.ChattelMortgageSSA,
            AmortisationCalculatorType.ConsumerLoan,
            AmortisationCalculatorType.LeaseNovatedLease,
            AmortisationCalculatorType.PersonalLoan,
            AmortisationCalculatorType.RentalOperatingLease,
          ],
          type
        ) && (
          <>
            <Grid xs={4}>
              <FieldWrapper
                fieldId={'balloonMethod'}
                label={'Balloon Method'}
                renderField={(_, id) => (
                  <ToggleButtonField control={control} name={'balloon.method'} id={id}>
                    <ToggleButton value={FinancialMethod.Dollar}>$</ToggleButton>
                    <ToggleButton value={FinancialMethod.Percentage}>%</ToggleButton>
                  </ToggleButtonField>
                )}
              />
            </Grid>

            <Grid xs={4}>
              <FieldWrapper
                fieldId={'balloonAmount'}
                label={'Net Balloon'}
                error={!!errors.balloon?.amount}
                errorMessage={errors.balloon?.amount?.message}
                renderField={(error, id) => (
                  <Stack direction={'row'} spacing={2}>
                    <CurrencyField
                      id={id}
                      control={control}
                      name={'balloon.amount'}
                      error={error}
                      disabled={balloonMethod === FinancialMethod.Percentage}
                      decimalScale={2}
                      placeholder={'0.00'}
                    />

                    <PercentageField
                      control={control}
                      name={'balloon.percentage'}
                      error={error}
                      disabled={balloonMethod === FinancialMethod.Dollar}
                      onBlur={() => trigger('balloon.amount')}
                    />
                  </Stack>
                )}
              />
            </Grid>
          </>
        )}
      </Grid>
    </Box>
  );
};
