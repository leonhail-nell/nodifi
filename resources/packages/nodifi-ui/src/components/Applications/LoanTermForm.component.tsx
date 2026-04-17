import { Autocomplete, InputAdornment, TextField, ToggleButton } from '@mui/material';
import { t } from '@nodifi/i18n';
import { EnumsApplicationsProductType, EnumsRepaymentType, NodifiEnumValuesFrequency } from '@nodifi/types';
import { removeNonNumeric } from '@nodifi/utils';
import { useMemo } from 'react';
import { Control, Controller, useFormState, useWatch } from 'react-hook-form';
import { NumericFormat } from 'react-number-format';
import { DateFormat, LoanPaymentFrequencyOptions, PaymentTermOptions } from '../../constants';
import { EditLoanSpecificDetailsSchemaType } from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { DatePickerField } from '../Forms/DatePickerField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../Forms/ToggleButtonField.component';

interface LoanTermFormProps {
  control: Control<EditLoanSpecificDetailsSchemaType>;
  isClosedWon: boolean;
}

export const LoanTermForm = ({ control, isClosedWon }: LoanTermFormProps) => {
  const { errors } = useFormState({ control });

  const [paymentTermInMonths, paymentFrequency, type] = useWatch({
    control,
    name: ['paymentTermInMonths', 'paymentFrequency', 'productType'],
  });

  const termEndLabel = useMemo(() => {
    const baseLabel = t(paymentFrequency ?? NodifiEnumValuesFrequency.Monthly, { ns: 'frequencySuffix' });

    if (
      paymentFrequency !== NodifiEnumValuesFrequency.Monthly &&
      paymentFrequency !== NodifiEnumValuesFrequency.Structured
    ) {
      return baseLabel + ` (${paymentTermInMonths} Months)`;
    }

    return baseLabel;
  }, [paymentFrequency, paymentTermInMonths]);

  const showRepaymentType = useMemo(() => type === EnumsApplicationsProductType.InvestmentCommercialProperty, [type]);

  return (
    <>
      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 6, xl: 4 }} alignItems={'center'}>
        <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
          {type && (
            <FieldWrapper
              fieldId={'frequency'}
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
                      onChange={(_, data) => data && onChange(data.value)}
                      value={LoanPaymentFrequencyOptions(type).find((o) => o.value === value) ?? null}
                      options={LoanPaymentFrequencyOptions(type)}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          )}
        </LayoutGridItem>

        <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
          <FieldWrapper
            fieldId={'paymentTerm'}
            label={'Term'}
            error={!!errors.paymentTerm}
            errorMessage={errors.paymentTerm?.message}
            renderField={() => (
              <Controller
                name={'paymentTerm'}
                control={control}
                render={({ field: { ref, onChange, ...rest } }) => (
                  <NumericFormat
                    customInput={TextField}
                    decimalScale={0}
                    allowNegative={false}
                    onChange={(e) => {
                      onChange(removeNonNumeric(e.target.value));
                    }}
                    InputProps={{
                      endAdornment: <InputAdornment position="end">{termEndLabel}</InputAdornment>,
                      inputProps: { style: { textAlign: 'right' } },
                      ref,
                    }}
                    {...rest}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>

        <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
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
                    onChange={(_, data) => {
                      onChange(data?.value ?? null);
                    }}
                    value={PaymentTermOptions?.find((option) => option.value === value) ?? null}
                    isOptionEqualToValue={(option, value) => option.value === value?.value}
                    options={PaymentTermOptions}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        </LayoutGridItem>

        {showRepaymentType && (
          <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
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
          </LayoutGridItem>
        )}

        <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
          {isClosedWon ? (
            <FieldWrapper
              fieldId={'settlementDate'}
              label={'Settlement'}
              error={!!errors.settlementDate}
              errorMessage={errors.settlementDate?.message}
              renderField={(error, id) => (
                <DatePickerField
                  id={id}
                  control={control}
                  name={'settlementDate'}
                  format={DateFormat.DAY_MONTH_YEAR}
                  error={error}
                  disableFuture
                />
              )}
            />
          ) : (
            <FieldWrapper
              fieldId={'estimatedSettlement'}
              label={'Estimated Settlement'}
              error={!!errors.estimatedSettlement}
              errorMessage={errors.estimatedSettlement?.message}
              renderField={(error, id) => (
                <DatePickerField
                  id={id}
                  control={control}
                  name={'estimatedSettlement'}
                  format={DateFormat.DAY_MONTH_YEAR}
                  error={error}
                />
              )}
            />
          )}
        </LayoutGridItem>

        <LayoutGridItem size={{ xs: 12, sm: 6, xl: 4 }}>
          <FieldWrapper
            fieldId={'maturityDate'}
            label={'Maturity Date'}
            error={!!errors.maturityDate}
            errorMessage={errors.maturityDate?.message}
            renderField={(error, id) => (
              <DatePickerField
                id={id}
                control={control}
                name={'maturityDate'}
                format={DateFormat.DAY_MONTH_YEAR}
                error={error}
                disabled={true}
              />
            )}
          />
        </LayoutGridItem>
      </LayoutGrid>
    </>
  );
};
