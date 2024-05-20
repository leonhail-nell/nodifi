import { FieldWrapper, LayoutGrid } from '@/components';
import { DateFormat } from '@/constants';
import { CitizenshipInformationSchemaType } from '@/schemas';
import { NodifiEnumValuesCountry, NodifiEnumValuesVisa } from '@/types/enums';
import { Autocomplete, Box, TextField, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { useCallback, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export const CitizenshipInformation = () => {
  const {
    control,
    formState: { errors },
    watch,
    setValue,
  } = useFormContext<{ citizenshipInformation: CitizenshipInformationSchemaType }>();

  const primaryCountryOfCitizenship = watch('citizenshipInformation.primaryCountryOfCitizenship');
  const secondaryCountryOfCitizenship = watch('citizenshipInformation.secondaryCountryOfCitizenship');

  const clearVisaFields = useCallback(() => {
    setValue('citizenshipInformation.visa', null);
    setValue('citizenshipInformation.visaExpiryDate', null);
  }, [setValue]);

  const showVisaField = useMemo(() => {
    const selectedCountries = [primaryCountryOfCitizenship, secondaryCountryOfCitizenship];

    if (
      (!primaryCountryOfCitizenship && !secondaryCountryOfCitizenship) ||
      selectedCountries.includes(NodifiEnumValuesCountry.Australia) ||
      selectedCountries.includes(NodifiEnumValuesCountry.NewZealand)
    ) {
      return false;
    }

    return true;
  }, [primaryCountryOfCitizenship, secondaryCountryOfCitizenship]);

  const handleChangeCountryOfCitizenship = useCallback(() => {
    if (!showVisaField) {
      clearVisaFields();
    }
  }, [clearVisaFields, showVisaField]);

  return (
    <Box>
      <Box marginBottom={1}>
        <Typography variant="h3">Citizenship Information</Typography>
      </Box>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <FieldWrapper
          fieldId={'primaryCountryOfCitizenship'}
          label={'Primary Country of Citizenship'}
          error={!!errors.citizenshipInformation?.primaryCountryOfCitizenship}
          errorMessage={errors.citizenshipInformation?.primaryCountryOfCitizenship?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="citizenshipInformation.primaryCountryOfCitizenship"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="primaryCountryOfCitizenship"
                  onChange={(_, data) => {
                    onChange(data);
                    handleChangeCountryOfCitizenship();
                  }}
                  value={value ?? null}
                  options={Object.values(NodifiEnumValuesCountry)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'secondaryCountryOfCitizenship'}
          label={'Secondary Country of Citizenship'}
          error={!!errors.citizenshipInformation?.secondaryCountryOfCitizenship}
          errorMessage={errors.citizenshipInformation?.secondaryCountryOfCitizenship?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="citizenshipInformation.secondaryCountryOfCitizenship"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="secondaryCountryOfCitizenship"
                  onChange={(_, data) => {
                    onChange(data);
                    handleChangeCountryOfCitizenship();
                  }}
                  value={value ?? null}
                  options={Object.values(NodifiEnumValuesCountry)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        {showVisaField && (
          <FieldWrapper
            fieldId={'visa'}
            label={'Visa'}
            error={!!errors.citizenshipInformation?.visa}
            errorMessage={errors.citizenshipInformation?.visa?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="citizenshipInformation.visa"
                render={({ field: { ref, onChange, value, ...field } }) => (
                  <Autocomplete
                    id="visa"
                    onChange={(_, data) => {
                      onChange(data);
                    }}
                    value={value ?? null}
                    options={Object.values(NodifiEnumValuesVisa)}
                    renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                  />
                )}
              />
            )}
          />
        )}

        {showVisaField && (
          <FieldWrapper
            fieldId={'visaExpiryDate'}
            label={'Visa Expiry Date'}
            error={!!errors.citizenshipInformation?.visaExpiryDate}
            errorMessage={errors.citizenshipInformation?.visaExpiryDate?.message}
            renderField={(error) => (
              <Controller
                control={control}
                name="citizenshipInformation.visaExpiryDate"
                render={({ field: { value, onChange, ...field } }) => (
                  <DesktopDatePicker
                    format={DateFormat.DAY_MONTH_YEAR}
                    value={value ?? null}
                    onChange={(value) => {
                      onChange(value);
                    }}
                    minDate={new Date()}
                    {...field}
                    slotProps={{
                      textField: { error, id: 'visaExpiryDate' },
                    }}
                  />
                )}
              />
            )}
          />
        )}
      </LayoutGrid>
    </Box>
  );
};
