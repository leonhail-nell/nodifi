import { DatePickerField, FieldWrapper } from '@/components';
import { AmortisationCalculatorProductOptions, DateFormat, TypeOfAmortisationCalculatorType } from '@/constants';
import { AmortisationCalculatorFormSchemaType } from '@/schemas';
import { EnumsLenderSlug } from '@/types/enums';
import { Autocomplete, Box, Stack, TextField } from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import { useMemo } from 'react';
import { Control, Controller, UseFormRegister, UseFormWatch, useFormState } from 'react-hook-form';

export type AmortisationCalculatorDetailsProps = {
  control: Control<AmortisationCalculatorFormSchemaType>;
  lenders?: App.Data.LenderData[];
  onLenderChange?: (value: string) => void;
  onChangeType: (value: TypeOfAmortisationCalculatorType) => void;
  showLenderDropdown: boolean;
  register: UseFormRegister<AmortisationCalculatorFormSchemaType>;
  watch: UseFormWatch<AmortisationCalculatorFormSchemaType>;
};

export const AmortisationCalculatorProduct = ({
  control,
  lenders,
  onChangeType,
  onLenderChange,
  showLenderDropdown,
  register,
  watch,
}: AmortisationCalculatorDetailsProps) => {
  const { errors } = useFormState({ control });

  const selectedLender = watch('lender');
  const isOtherLender = useMemo(
    () => lenders?.find((lender) => lender.slug === selectedLender)?.slug === EnumsLenderSlug.Other,
    [lenders, selectedLender]
  );

  return (
    <Box width={'100%'}>
      <Grid container columnSpacing={2}>
        {showLenderDropdown && (
          <>
            <Grid xs={6} md={4}>
              <FieldWrapper
                fieldId={'lender'}
                label={'Lender'}
                error={!!errors.lender}
                errorMessage={errors.lender?.message}
                renderField={(error, id) => (
                  <Controller
                    control={control}
                    name={'lender'}
                    render={({ field: { ref, onChange, value, ...field } }) => (
                      <Autocomplete
                        id={id}
                        onChange={(_, data) => {
                          onChange(data?.slug ?? null);
                          onLenderChange?.(data?.slug ?? '');
                        }}
                        autoSelect={false}
                        getOptionLabel={(option) => option.name}
                        value={lenders?.find((lender) => String(lender.slug) === value) ?? null}
                        isOptionEqualToValue={(option, value) => option.slug === value?.slug}
                        options={lenders ?? []}
                        renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                      />
                    )}
                  />
                )}
              />
            </Grid>

            {isOtherLender && (
              <Grid xs={6} md={4}>
                <FieldWrapper
                  fieldId={'otherLenderName'}
                  label={'Other Lender Name'}
                  error={!!errors.otherLenderName}
                  errorMessage={errors.otherLenderName?.message}
                  renderField={(error) => (
                    <TextField id={'otherLenderName'} error={error} {...register('otherLenderName')} />
                  )}
                />
              </Grid>
            )}
          </>
        )}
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
