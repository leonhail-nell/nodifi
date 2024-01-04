import {
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  PercentageField,
  QuoteCustomisationCommercialFormSchemaType,
  QuoteCustomisationFormSchemaType,
} from '@/components';
import { BrokerageMethods, TypeOfBrokerageMethods } from '@/constants';
import { QuoteFormSchemaType } from '@/pages';
import { Stack, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { Controller, FieldErrorsImpl, useFormContext } from 'react-hook-form';

export const QuoteCustomisationForm = () => {
  const {
    formState: { errors },
    control,
    setValue,
    watch,
    getValues,
  } = useFormContext<QuoteFormSchemaType>();

  const brokerageMethod = watch('quoteCustomisation.brokerageMethod');

  const isForBusiness = getValues('type') === 'business';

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
          decimalScale={0}
          control={control}
          name={'quoteCustomisation.brokerageAmount'}
          error={!!commercialErrors?.brokerageAmount}
        />
      );
    }

    return (
      <PercentageField
        fullWidth
        id={'brokerageAmount'}
        control={control}
        name={'quoteCustomisation.brokerageAmount'}
        decimalScale={0}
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
              decimalScale={0}
              control={control}
              name={'quoteCustomisation.originationFee'}
              placeholder="0"
              error={error}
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
                decimalScale={0}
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
                    <ToggleButtonGroup fullWidth {...field} exclusive id="brokerageMethod">
                      <ToggleButton sx={{ flexGrow: 1 }} value={'$'}>
                        $
                      </ToggleButton>
                      <ToggleButton
                        sx={{ flexGrow: 1 }}
                        value={'%'}
                        onClick={() => setValue('quoteCustomisation.brokerageMethod', '%')}
                      >
                        %
                      </ToggleButton>
                      <ToggleButton
                        sx={{ flexGrow: 1 }}
                        value={'preferredRate'}
                        onClick={() => setValue('quoteCustomisation.brokerageMethod', '%')}
                      >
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
                    id={'brokerageAmount'}
                    control={control}
                    name={'quoteCustomisation.brokerageAmount'}
                    decimalScale={0}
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
