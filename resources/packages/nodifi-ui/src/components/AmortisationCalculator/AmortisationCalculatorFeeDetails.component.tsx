import { CurrencyField, FieldWrapper } from '@/components';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { Box } from '@mui/material';
import Grid from '@mui/material/Grid2';
import { Control } from 'react-hook-form';

export type AmortisationCalculatorFeeDetailsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
};

export const AmortisationCalculatorFeeDetails = ({ control }: AmortisationCalculatorFeeDetailsProps) => {
  return (
    <Box width={'100%'}>
      <Grid container columnSpacing={2}>
        <Grid size={{ xs: 4 }}>
          <FieldWrapper
            fieldId={'upfrontFees'}
            label={'Upfront Fees'}
            renderField={(error, id) => (
              <CurrencyField
                id={id}
                control={control}
                name={'upfrontFees'}
                error={error}
                decimalScale={2}
                placeholder={'0.00'}
              />
            )}
          />
        </Grid>

        <Grid size={{ xs: 4 }}>
          <FieldWrapper
            fieldId={'financedFees'}
            label={'Financed Fees'}
            renderField={(error, id) => (
              <CurrencyField
                id={id}
                control={control}
                name={'financedFees'}
                error={error}
                decimalScale={2}
                placeholder={'0.00'}
              />
            )}
          />
        </Grid>

        <Grid size={{ xs: 4 }}>
          <FieldWrapper
            fieldId={'monthlyFee'}
            label={'Monthly Fee'}
            renderField={(error, id) => (
              <CurrencyField
                id={id}
                control={control}
                name={'monthlyFee'}
                error={error}
                decimalScale={2}
                placeholder={'0.00'}
              />
            )}
          />
        </Grid>
      </Grid>
    </Box>
  );
};
