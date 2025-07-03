import { InputAdornment, TextField } from '@mui/material';
import { EnumsFinancialMethod } from '@nodifi/types';
import { useMemo } from 'react';
import { Control, Controller, FieldErrorsImpl, useFormState } from 'react-hook-form';
import { NumericFormat } from 'react-number-format';
import { ConsumerLoanSchemaType, QuoteCustomisationFormSchemaType, QuoteFormSchemaType } from '../../../schemas';
import { formatCurrency } from '../../../utils';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../../Forms/PercentageField.component';

export const ConsumerLoanQuoteResultsSummary = ({
  quote,
  control,
  isLoading = false,
}: {
  quote: ConsumerLoanSchemaType;
  control: Control<QuoteFormSchemaType>;
  isLoading?: boolean;
}) => {
  const {
    loanRequirements: { requiredLoanAmount, balloon, preferredLoanTerm },
    assetInformation: { assetCondition, assetType, assetSubtype, yearOfManufacture: vehicleYear },
  } = quote;

  const { errors } = useFormState<QuoteFormSchemaType>({ control });

  const consumerErrors = errors.quoteCustomisation as FieldErrorsImpl<QuoteCustomisationFormSchemaType> | undefined;

  const balloonText = useMemo(
    () =>
      `${formatCurrency(balloon?.amount ?? 0)}` +
      (balloon?.method === EnumsFinancialMethod.Percentage ? ` (${balloon?.percentage ?? '0'}%)` : ''),
    [balloon?.amount, balloon?.method, balloon?.percentage]
  );

  return (
    <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 3, lg: 2 }} spacing={3}>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 3, lg: 2 }}>
        <FieldWrapper
          fieldId={'originationFee'}
          label={'Origination Fee'}
          error={!!consumerErrors?.originationFee}
          errorMessage={consumerErrors?.originationFee?.message}
          renderField={(error) => (
            <Controller
              name={'quoteCustomisation.originationFee'}
              render={({ field: { onChange, name, value } }) => (
                <NumericFormat
                  fullWidth
                  customInput={TextField}
                  error={error}
                  thousandSeparator={true}
                  name={name}
                  onValueChange={(v) => {
                    onChange(v.value);
                  }}
                  disabled={isLoading}
                  variant={'outlined'}
                  allowNegative={false}
                  value={value}
                  placeholder={'0.00'}
                  slotProps={{
                    input: {
                      startAdornment: <InputAdornment position={'start'}>$</InputAdornment>,
                      style: { textAlign: 'right' },
                    },
                  }}
                />
              )}
            />
          )}
        />
      </LayoutGridItem>

      <FieldWrapper
        fieldId={'customerRateReduction'}
        label={'Customer Rate Reduction'}
        error={!!consumerErrors?.customerRateReduction}
        errorMessage={consumerErrors?.customerRateReduction?.message}
        renderField={(error) => (
          <PercentageField
            fullWidth
            id={'brokerageAmount'}
            control={control}
            name={'quoteCustomisation.customerRateReduction'}
            error={error}
            disabled={isLoading}
            decimalScale={2}
          />
        )}
      />

      <KeyValue
        height={'100%'}
        alignItems={'flex-start'}
        justifyContent={'center'}
        keyText={'Asset'}
        valueText={`${assetCondition} ${vehicleYear} ${assetSubtype || assetType}`}
      />

      <KeyValue
        height={'100%'}
        alignItems={'flex-start'}
        justifyContent={'center'}
        keyText={'Required Loan Amount'}
        valueText={requiredLoanAmount ? formatCurrency(requiredLoanAmount) : '-'}
      />

      <KeyValue
        height={'100%'}
        alignItems={'flex-start'}
        justifyContent={'center'}
        keyText={'Preferred Loan Term'}
        valueText={`${preferredLoanTerm} Months`}
      />

      <KeyValue height={'100%'} justifyContent={'center'} keyText={'Balloon'} valueText={balloonText} />
    </LayoutGrid>
  );
};
