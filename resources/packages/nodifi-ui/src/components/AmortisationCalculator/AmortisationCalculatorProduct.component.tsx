import { DatePickerField, FieldWrapper } from '@/components';
import { AmortisationCalculatorProductOptions, DateFormat, TypeOfAmortisationCalculatorType } from '@/constants';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { Autocomplete, Box, Stack, TextField } from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import { Control, Controller } from 'react-hook-form';

export type AmortisationCalculatorDetailsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  onChangeType: (value: TypeOfAmortisationCalculatorType) => void;
};

export const AmortisationCalculatorProduct = ({ control, onChangeType }: AmortisationCalculatorDetailsProps) => {
  return (
    <Box width={'100%'}>
      <Grid container columnSpacing={2}>
        <Grid xs={6} md={4}>
          <Stack>
            <FieldWrapper
              fieldId={'product'}
              label={'Product'}
              renderField={(error, id) => (
                <Controller
                  control={control}
                  name={'type'}
                  render={({ field: { ref, onChange, value, ...field } }) => (
                    <Autocomplete
                      id={id}
                      onChange={(_, data) => {
                        onChangeType(data?.value);
                        onChange(data?.value);
                      }}
                      disableClearable
                      value={
                        AmortisationCalculatorProductOptions.find((o) => o.value === value) ??
                        AmortisationCalculatorProductOptions[0]
                      }
                      isOptionEqualToValue={(option, value) => option.value === value.value}
                      options={AmortisationCalculatorProductOptions}
                      renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                    />
                  )}
                />
              )}
            />
          </Stack>
        </Grid>

        <Grid xs={6} md={4}>
          <FieldWrapper
            fieldId={'estimatedSettlementDate'}
            label={'Estimated Settlement Date'}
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
        </Grid>
      </Grid>
    </Box>
  );
};
