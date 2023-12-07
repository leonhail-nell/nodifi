import {
  CurrencyField,
  FieldWrapper,
  MaskedTextField,
  QuoteCustomisationFormProps,
  QuoteCustomisationFormSchemaType,
} from '@/components';
import { BrokerageMethods, TypeOfBrokerageMethods } from '@/constants';
import { maskitoNumberOptionsGenerator } from '@maskito/kit';
import { Grid, InputAdornment, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { Controller, useFormContext } from 'react-hook-form';

export const QuoteCustomisationForm = ({ isForBusiness = false }: QuoteCustomisationFormProps) => {
  const {
    formState: { errors },
    register,
    control,
    setValue,
    watch,
  } = useFormContext<{ quoteCustomisation: QuoteCustomisationFormSchemaType }>();

  const brokerageMethod = watch('quoteCustomisation.brokerageMethod');

  const brokerageField = (method?: TypeOfBrokerageMethods) => {
    if (method === BrokerageMethods.dollar) {
      return (
        <CurrencyField
          fullWidth
          id="brokerageAmount"
          placeholder="0"
          currencyOptions={{ precision: 0 }}
          {...register('quoteCustomisation.brokerageAmount')}
          error={!!errors.quoteCustomisation?.brokerageAmount}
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
        error={!!errors.quoteCustomisation?.brokerageAmount}
        InputProps={{
          endAdornment: <InputAdornment position={'end'}>%</InputAdornment>,
          inputProps: { style: { textAlign: 'right' } },
        }}
      />
    );
  };

  return (
    <Grid container columnSpacing={3} rowSpacing={1}>
      <Grid item xs={6}>
        <FieldWrapper
          fieldId="originationFee"
          label="Origination Fee"
          error={!!errors.quoteCustomisation?.originationFee}
          errorMessage={errors.quoteCustomisation?.originationFee?.message}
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
      </Grid>
      {!isForBusiness && (
        <Grid item xs={6}>
          <FieldWrapper
            fieldId="customerRateReduction"
            label="Customer Rate Reduction"
            error={!!errors.quoteCustomisation?.customerRateReduction}
            errorMessage={errors.quoteCustomisation?.customerRateReduction?.message}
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
        </Grid>
      )}
      {isForBusiness && (
        <>
          <Grid item xs={12} marginBottom={2}>
            <Typography variant={'h3'}>Brokerage</Typography>
          </Grid>
          <Grid item sm={6}>
            <FieldWrapper
              fieldId="brokerageMethod"
              label="Method"
              error={!!errors.quoteCustomisation?.brokerageMethod}
              errorMessage={errors.quoteCustomisation?.brokerageMethod?.message}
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
          </Grid>
          {brokerageMethod === BrokerageMethods.preferredRate ? (
            <Grid item xs={6}>
              <FieldWrapper
                fieldId="preferredRate"
                label={'Preferred Rate'}
                error={!!errors.quoteCustomisation?.preferredRate}
                errorMessage={errors.quoteCustomisation?.preferredRate?.message}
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
            </Grid>
          ) : (
            <Grid item xs={6}>
              <FieldWrapper
                fieldId="brokerageAmount"
                label={
                  brokerageMethod === BrokerageMethods.dollar ? 'Brokerage Amount' : 'Brokerage Percentage (exGST)'
                }
                error={!!errors.quoteCustomisation?.brokerageAmount}
                errorMessage={errors.quoteCustomisation?.brokerageAmount?.message}
                renderField={() => brokerageField(brokerageMethod)}
              />
            </Grid>
          )}
        </>
      )}
    </Grid>
  );
};
