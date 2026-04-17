import { Autocomplete, Box, InputAdornment, TextField, ToggleButton } from '@mui/material';
import { t } from '@nodifi/i18n';
import {
  EnumsApplicationsProductType,
  EnumsRepaymentType,
  NodifiEnumValuesFrequency,
  TypeOfEnumsApplicationsProductType,
} from '@nodifi/types';
import { calculateTermsInMonths, itemExists } from '@nodifi/utils';
import { useMemo } from 'react';
import { Control, Controller, useFormState, useWatch } from 'react-hook-form';
import { AmortisationCalculatorPaymentFrequencyOptions, DateFormat, PaymentTermsOptions } from '../../constants';
import { AmortisationCalculatorFormSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { DatePickerField } from '../Forms/DatePickerField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../Forms/MaskedNumberField.component';
import { PercentageField } from '../Forms/PercentageField.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

type AmortisationCalculatorLoanDetailsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  type: TypeOfEnumsApplicationsProductType;
};

export const AmortisationCalculatorLoanDetails = ({ control, type }: AmortisationCalculatorLoanDetailsProps) => {
  const { errors } = useFormState({ control });
  const [paymentFrequency, term] = useWatch({
    control,
    name: ['paymentFrequency', 'term'],
  });
  const paymentTermInMonths = useMemo(
    () => calculateTermsInMonths(Number(term || 0), paymentFrequency),
    [paymentFrequency, term]
  );

  const termEndLabel = useMemo(() => {
    const baseLabel = t(paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencySuffix' });
    const pluralSuffix = Number(paymentTermInMonths) === 1 ? '' : 's';

    if (
      paymentFrequency !== NodifiEnumValuesFrequency.Monthly &&
      paymentFrequency !== NodifiEnumValuesFrequency.Structured
    ) {
      return baseLabel + ` (${paymentTermInMonths} Month${pluralSuffix})`;
    }

    return baseLabel;
  }, [paymentFrequency, paymentTermInMonths]);

  return (
    <Box width={'100%'}>
      <LayoutGrid container columnSpacing={2} breakPoints={{ xs: 4 }}>
        {itemExists(
          [
            EnumsApplicationsProductType.ChattelMortgageSSA,
            EnumsApplicationsProductType.ConsumerLoan,
            EnumsApplicationsProductType.RentalOperatingLease,
          ],
          type
        ) && (
          <FieldWrapper
            fieldId={'wholesaleRate'}
            label={t(`wholesaleRateLabel.${type}`, { ns: 'amortisationCalculator' })}
            error={!!errors.wholesaleRate}
            errorMessage={errors.wholesaleRate?.message}
            renderField={(error, id) => (
              <PercentageField id={id} control={control} name={'wholesaleRate'} error={error} />
            )}
          />
        )}

        <FieldWrapper
          fieldId={'paymentFrequency'}
          label={'Payment Frequency'}
          error={!!errors.paymentFrequency}
          errorMessage={errors.paymentFrequency?.message}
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

        <FieldWrapper
          fieldId={'term'}
          label={'Term'}
          error={!!errors.term}
          errorMessage={errors.term?.message}
          renderField={(error, id) => (
            <MaskedNumberField
              id={id}
              error={error}
              control={control}
              name={'term'}
              inputProps={{ style: { textAlign: 'right' } }}
              InputProps={{
                endAdornment: <InputAdornment position={'end'}>{termEndLabel}</InputAdornment>,
              }}
            />
          )}
        />

        <FieldWrapper
          fieldId={'paymentTerms'}
          label={'Payment Terms'}
          error={!!errors.paymentTerms}
          errorMessage={errors.paymentTerms?.message}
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

        <FieldWrapper
          fieldId={'estimatedSettlementDate'}
          label={'Estimated Settlement'}
          renderField={(error, id) => (
            <DatePickerField
              id={id}
              control={control}
              name={'estimatedSettlementDate'}
              error={error}
              format={DateFormat.DAY_MONTH_YEAR}
            />
          )}
        />

        {type === EnumsApplicationsProductType.InvestmentCommercialProperty && (
          <FieldWrapper
            fieldId={'repaymentType'}
            label={'Repayment Type'}
            renderField={(_, id) => (
              <ToggleButtonField control={control} name={'repaymentType'} id={id}>
                <ToggleButton value={EnumsRepaymentType.PrincipalAndInterest}>Principal & Interest</ToggleButton>
                <ToggleButton value={EnumsRepaymentType.InterestOnly}>Interest Only</ToggleButton>
              </ToggleButtonField>
            )}
          />
        )}
      </LayoutGrid>
    </Box>
  );
};
