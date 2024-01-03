import {
  CurrencyField,
  FieldWrapper,
  LayoutGrid,
  MaskedTextField,
  QuoteCustomisationCommercialFormSchemaType,
  QuoteCustomisationFormSchemaType,
} from '@/components';
import { BrokerageMethods, TypeOfBrokerageMethods } from '@/constants';
import { QuoteFormSchemaType } from '@/pages';
import { maskitoNumberOptionsGenerator } from '@maskito/kit';
import { InputAdornment, Stack, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { Controller, FieldErrorsImpl, useFormContext } from 'react-hook-form';

export const QuoteCustomisationForm = () => {
  const {
    formState: { errors },
    register,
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
          currencyOptions={{ precision: 0 }}
          {...register('quoteCustomisation.brokerageAmount')}
          error={!!commercialErrors?.brokerageAmount}
        />
      );
    }

    return (
      <MaskedTextField
        fullWidth
        id="brokerageAmount"
        maskOptions={maskitoNumberOptionsGenerator({ min: 0, max: 100, precision: 0 })}
        ptRegister={register('quoteCustomisation.brokerageAmount')}
        name={'quoteCustomisation.brokerageAmount'}
        error={!!commercialErrors?.brokerageAmount}
        InputProps={{
          endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
          inputProps: { style: { textAlign: 'right' } },
        }}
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
              currencyOptions={{ precision: 0 }}
              placeholder="0"
              error={error}
              {...register('quoteCustomisation.originationFee')}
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
              <MaskedTextField
                fullWidth
                id="customerRateReduction"
                maskOptions={maskitoNumberOptionsGenerator({ min: 0, max: 100, precision: 2 })}
                ptRegister={register('quoteCustomisation.customerRateReduction')}
                error={error}
                InputProps={{
                  endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                  inputProps: { style: { textAlign: 'right' } },
                }}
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
                  <MaskedTextField
                    fullWidth
                    id="brokerageAmount"
                    maskOptions={maskitoNumberOptionsGenerator({ min: 0, max: 100, precision: 0 })}
                    ptRegister={register('quoteCustomisation.brokerageAmount')}
                    name={'quoteCustomisation.brokerageAmount'}
                    error={error}
                    InputProps={{
                      endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
                      inputProps: { style: { textAlign: 'right' } },
                    }}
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
