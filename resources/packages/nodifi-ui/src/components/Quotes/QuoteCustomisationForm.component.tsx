import { Stack, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { EnumsApplicationsProductType } from '@nodifi/types';
import { Controller, FieldErrorsImpl, useFormContext } from 'react-hook-form';
import { BrokerageMethods, MAX_QUOTABLE_VALUE, TypeOfBrokerageMethods } from '../../constants';
import {
  QuoteCustomisationCommercialFormSchemaType,
  QuoteCustomisationFormSchemaType,
  QuoteFormSchemaType,
} from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { PercentageField } from '../Forms/PercentageField.component';

export const QuoteCustomisationForm = () => {
  const {
    formState: { errors },
    control,
    setValue,
    watch,
    getValues,
  } = useFormContext<QuoteFormSchemaType>();

  const brokerageMethod = watch('quoteCustomisation.brokerageMethod');

  const isForBusiness = getValues('type') === EnumsApplicationsProductType.ChattelMortgageSSA;

  const consumerErrors = errors.quoteCustomisation as FieldErrorsImpl<QuoteCustomisationFormSchemaType> | undefined;
  const commercialErrors = errors.quoteCustomisation as
    | FieldErrorsImpl<QuoteCustomisationCommercialFormSchemaType>
    | undefined;

  const brokerageField = (method?: TypeOfBrokerageMethods) => {
    if (method === BrokerageMethods.dollar) {
      return (
        <CurrencyField
          fullWidth
          id="brokerageAmount"
          placeholder="0"
          control={control}
          name={'quoteCustomisation.brokerageAmount'}
          error={!!commercialErrors?.brokerageAmount}
          maxValue={MAX_QUOTABLE_VALUE}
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
        error={!!commercialErrors?.brokerageAmount}
      />
    );
  };

  return (
    <Stack spacing={2}>
      <LayoutGrid columnSpacing={2} breakPoints={{ xs: 12, sm: 6 }}>
        <FieldWrapper
          fieldId="originationFee"
          label="Origination Fee"
          error={!!consumerErrors?.originationFee}
          errorMessage={consumerErrors?.originationFee?.message}
          renderField={(error) => (
            <CurrencyField
              id="originationFee"
              fullWidth
              control={control}
              name={'quoteCustomisation.originationFee'}
              placeholder="0"
              error={error}
              maxValue={MAX_QUOTABLE_VALUE}
            />
          )}
        />

        {!isForBusiness && (
          <FieldWrapper
            fieldId="customerRateReduction"
            label="Customer Rate Reduction"
            error={!!consumerErrors?.customerRateReduction}
            errorMessage={consumerErrors?.customerRateReduction?.message}
            renderField={(error) => (
              <PercentageField
                fullWidth
                id={'customerRateReduction'}
                control={control}
                name={'quoteCustomisation.customerRateReduction'}
                decimalScale={2}
                error={error}
              />
            )}
          />
        )}
      </LayoutGrid>

      {isForBusiness && (
        <Stack spacing={2}>
          <Typography variant={'h3'}>Brokerage</Typography>

          <LayoutGrid spacing={2} breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId="brokerageMethod"
              label="Method"
              error={!!commercialErrors?.brokerageMethod}
              errorMessage={commercialErrors?.brokerageMethod?.message}
              renderField={() => (
                <Controller
                  control={control}
                  name="quoteCustomisation.brokerageMethod"
                  render={({ field }) => (
                    <ToggleButtonGroup
                      fullWidth
                      {...field}
                      exclusive
                      id="brokerageMethod"
                      onClick={() => {
                        setValue('quoteCustomisation.brokerageAmount', '');
                        setValue('quoteCustomisation.preferredRate', '');
                      }}
                    >
                      <ToggleButton sx={{ flex: 1 }} value={'$'}>
                        $
                      </ToggleButton>
                      <ToggleButton sx={{ flex: 1 }} value={'%'}>
                        %
                      </ToggleButton>
                      <ToggleButton sx={{ flex: 2 }} value={'preferredRate'}>
                        Preferred Rate
                      </ToggleButton>
                    </ToggleButtonGroup>
                  )}
                />
              )}
            />
            {brokerageMethod === BrokerageMethods.preferredRate ? (
              <FieldWrapper
                fieldId="preferredRate"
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
                  />
                )}
              />
            ) : (
              <FieldWrapper
                fieldId="brokerageAmount"
                label={
                  brokerageMethod === BrokerageMethods.dollar ? 'Brokerage Amount' : 'Brokerage Percentage (exGST)'
                }
                error={!!commercialErrors?.brokerageAmount}
                errorMessage={commercialErrors?.brokerageAmount?.message}
                renderField={() => brokerageField(brokerageMethod)}
              />
            )}
          </LayoutGrid>
        </Stack>
      )}
    </Stack>
  );
};
