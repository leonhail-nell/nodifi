import { InputAdornment, TextField, ToggleButton, ToggleButtonGroup } from '@mui/material';
import { EnumsFinancialMethod, NodifiEnumValuesIncomeVerificationMethod } from '@nodifi/types';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { Control, Controller, FieldErrorsImpl, UseFormSetValue, useFormState, useWatch } from 'react-hook-form';
import { NumericFormat } from 'react-number-format';
import { BrokerageMethods, DateFormat, TypeOfBrokerageMethods } from '../../../constants';
import {
  ChattelMortgageSchemaType,
  QuoteCustomisationCommercialFormSchemaType,
  QuoteCustomisationFormSchemaType,
  QuoteFormSchemaType,
} from '../../../schemas';
import { formatCurrency } from '../../../utils';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../../Forms/PercentageField.component';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';

export const ChattelMortgageQuoteResultsSummary = ({
  quote,
  control,
  setValue,
  isLoading = false,
}: {
  quote: ChattelMortgageSchemaType;
  control: Control<QuoteFormSchemaType>;
  setValue: UseFormSetValue<QuoteFormSchemaType>;
  isLoading?: boolean;
}) => {
  const {
    loanRequirements: { requiredLoanAmount, purchasePrice, balloon, preferredLoanTerm, paymentTerms },
    assetInformation: { assetCondition, assetType, assetSubtype, yearOfManufacture: vehicleYear },
    applicantSituationCommercial: { abnRegisteredDate, gstRegistrationDate, isGstRegistered },
  } = quote;

  const { errors } = useFormState<QuoteFormSchemaType>({ control });
  const [brokerageMethod, brokerageAmount] = useWatch<QuoteFormSchemaType>({
    control,
    name: ['quoteCustomisation.brokerageMethod', 'quoteCustomisation.brokerageAmount'],
  });

  const consumerErrors = errors.quoteCustomisation as FieldErrorsImpl<QuoteCustomisationFormSchemaType> | undefined;
  const commercialErrors = errors.quoteCustomisation as
    | FieldErrorsImpl<QuoteCustomisationCommercialFormSchemaType>
    | undefined;

  const balloonText = useMemo(
    () =>
      `${formatCurrency(balloon?.amount ?? 0)}` +
      (balloon?.method === EnumsFinancialMethod.Percentage ? ` (${balloon?.percentage ?? '0'}%)` : ''),
    [balloon?.amount, balloon?.method, balloon?.percentage]
  );

  const formattedLoanTerm = useMemo(() => {
    return `${preferredLoanTerm} Months ${paymentTerms}`;
  }, [paymentTerms, preferredLoanTerm]);

  const handleClickMethod = useCallback(
    (method: TypeOfBrokerageMethods) => {
      if (method === brokerageMethod) return;

      if (method === BrokerageMethods.percent) {
        setValue('quoteCustomisation.brokerageAmount', String((Number(brokerageAmount) / Number(purchasePrice)) * 100));
        setValue('quoteCustomisation.preferredRate', '');
      }

      if (method === BrokerageMethods.dollar) {
        setValue('quoteCustomisation.brokerageAmount', String((Number(purchasePrice) / 100) * Number(brokerageAmount)));
        setValue('quoteCustomisation.preferredRate', '');
      }

      if (method === BrokerageMethods.preferredRate) {
        setValue('quoteCustomisation.brokerageAmount', '');
      }
    },
    [brokerageMethod, setValue, brokerageAmount, purchasePrice]
  );

  const brokerageField = (method?: TypeOfBrokerageMethods) => {
    if (method === BrokerageMethods.dollar) {
      return (
        <Controller
          name={'quoteCustomisation.brokerageAmount'}
          render={({ field: { onChange, name, value } }) => (
            <NumericFormat
              fullWidth
              customInput={TextField}
              error={!!commercialErrors?.brokerageAmount}
              thousandSeparator={true}
              name={name}
              onValueChange={(v) => {
                onChange(v.value);
              }}
              variant={'outlined'}
              allowNegative={false}
              value={value}
              disabled={isLoading}
              slotProps={{
                input: {
                  startAdornment: <InputAdornment position={'start'}>$</InputAdornment>,
                  style: { textAlign: 'right' },
                },
              }}
            />
          )}
        />
      );
    }

    return (
      <PercentageField
        fullWidth
        id={'brokerageAmount'}
        control={control}
        name={'quoteCustomisation.brokerageAmount'}
        decimalScale={2}
        disabled={isLoading}
        error={!!commercialErrors?.brokerageAmount}
      />
    );
  };

  return (
    <LayoutGrid container breakPoints={{ xs: 12, sm: 6, md: 3, lg: 2 }} spacing={3}>
      <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 6, lg: 3 }}>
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

      <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 6, lg: 3 }}>
        <FieldWrapper
          fieldId={'brokerageMethod'}
          label={'Method'}
          error={!!commercialErrors?.brokerageMethod}
          errorMessage={commercialErrors?.brokerageMethod?.message}
          renderField={(_, id) => (
            <Controller
              control={control}
              name={'quoteCustomisation.brokerageMethod'}
              render={({ field }) => (
                <ToggleButtonGroup fullWidth {...field} exclusive id={id} disabled={isLoading}>
                  <ToggleButton value={'$'} onClick={() => handleClickMethod(BrokerageMethods.dollar)}>
                    $
                  </ToggleButton>
                  <ToggleButton value={'%'} onClick={() => handleClickMethod(BrokerageMethods.percent)}>
                    %
                  </ToggleButton>
                  <ToggleButton
                    sx={{ flexGrow: 1, textWrap: 'nowrap' }}
                    value={'preferredRate'}
                    onClick={() => handleClickMethod(BrokerageMethods.preferredRate)}
                  >
                    Preferred Rate
                  </ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          )}
        />
      </LayoutGridItem>

      {brokerageMethod === BrokerageMethods.preferredRate ? (
        <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 6, lg: 3 }}>
          <FieldWrapper
            fieldId={'preferredRate'}
            label={'Preferred Rate'}
            error={!!commercialErrors?.preferredRate}
            errorMessage={commercialErrors?.preferredRate?.message}
            renderField={(error) => (
              <PercentageField
                fullWidth
                id={'preferredRate'}
                control={control}
                name={'quoteCustomisation.preferredRate'}
                decimalScale={2}
                error={error}
                disabled={isLoading}
              />
            )}
          />
        </LayoutGridItem>
      ) : (
        <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 6, lg: 3 }}>
          <FieldWrapper
            fieldId={'brokerageAmount'}
            label={brokerageMethod === BrokerageMethods.dollar ? 'Brokerage Amount' : 'Brokerage Percentage (exGST)'}
            error={!!commercialErrors?.brokerageAmount}
            errorMessage={commercialErrors?.brokerageAmount?.message}
            renderField={() => brokerageField(brokerageMethod)}
          />
        </LayoutGridItem>
      )}

      <LayoutGridItem breakPoints={{ xs: 12, sm: 6, md: 6, lg: 3 }}>
        <FieldWrapper
          fieldId={'incomeVerificationMethod'}
          label={'Business Income Verification Method'}
          renderField={() => (
            <Controller
              control={control}
              name={'applicantSituationCommercial.incomeVerificationMethod'}
              render={({ field }) => (
                <ToggleButtonGroup {...field} exclusive fullWidth>
                  <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesIncomeVerificationMethod.FullDocumentation}>
                    Full Doc
                  </ToggleButton>
                  <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesIncomeVerificationMethod.SelfDeclaration}>
                    No Doc
                  </ToggleButton>
                  <ToggleButton sx={{ flexGrow: 1 }} value={NodifiEnumValuesIncomeVerificationMethod.LiteDocumentation}>
                    Lite Doc
                  </ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          )}
        />
      </LayoutGridItem>

      <KeyValue
        height={'100%'}
        justifyContent={'flex-start'}
        keyText={'Asset'}
        valueText={`${assetCondition} ${vehicleYear} ${assetSubtype || assetType}`}
      />

      <KeyValue
        height={'100%'}
        justifyContent={'flex-start'}
        keyText={'Required Loan Amount'}
        valueText={requiredLoanAmount ? formatCurrency(requiredLoanAmount) : '-'}
      />

      <KeyValue
        height={'100%'}
        justifyContent={'flex-start'}
        keyText={'Preferred Loan Term'}
        valueText={formattedLoanTerm}
      />

      <KeyValue height={'100%'} justifyContent={'flex-start'} keyText={'Balloon'} valueText={balloonText} />

      <KeyValue
        keyText={'ABN Registered Date'}
        valueText={abnRegisteredDate ? format(abnRegisteredDate, DateFormat.DAY_MONTH_YEAR) : '-'}
      />

      {isGstRegistered && (
        <KeyValue
          keyText={'GST Registered Date'}
          valueText={gstRegistrationDate ? format(gstRegistrationDate, DateFormat.DAY_MONTH_YEAR) : '-'}
        />
      )}
    </LayoutGrid>
  );
};
