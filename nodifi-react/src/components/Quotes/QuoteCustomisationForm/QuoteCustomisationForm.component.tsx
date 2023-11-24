import {
  CurrencyField,
  FieldWrapper,
  MaskedTextField,
  QuoteCustomisationFormProps,
  QuoteCustomisationFormSchemaType,
} from '@/components';
import { DevTool } from '@hookform/devtools';
import { maskitoNumberOptionsGenerator } from '@maskito/kit';
import { Grid, InputAdornment } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const QuoteCustomisationForm = ({ isForBusiness = false }: QuoteCustomisationFormProps) => {
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<{ quoteCustomisation: QuoteCustomisationFormSchemaType }>();

  return (
    <Grid container columnSpacing={3} rowSpacing={1}>
      <DevTool control={control} />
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
      {isForBusiness ? (
        <Grid item xs={6}>
          <FieldWrapper
            fieldId="preferredRate"
            label="Preferred Rate"
            error={!!errors.quoteCustomisation?.preferredRate}
            errorMessage={errors.quoteCustomisation?.preferredRate?.message}
            renderField={(error) => (
              <MaskedTextField
                fullWidth
                id="preferredRate"
                maskOptions={maskitoNumberOptionsGenerator({ min: 0, max: 100, precision: 2 })}
                ptRegister={register('quoteCustomisation.preferredRate')}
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
    </Grid>
  );
};
