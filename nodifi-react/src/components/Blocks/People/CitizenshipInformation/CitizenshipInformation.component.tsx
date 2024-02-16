import { FieldWrapper, LayoutGrid } from '@/components';
import { DateFormat } from '@/constants';
import { NodifiEnumValuesCountry, NodifiEnumValuesVisa } from '@/types/enums';
import { Autocomplete, Box, TextField, Typography } from '@mui/material';
import { DateValidationError, DesktopDatePicker } from '@mui/x-date-pickers';
import { t } from 'i18next';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { CitizenshipInformationSchemaType } from './CitizenshipInformation.schema';

export const CitizenshipInformation = () => {
  const {
    control,
    formState: { errors },
    setError,
    watch,
    clearErrors,
  } = useFormContext<{ citizenshipInformation: CitizenshipInformationSchemaType }>();

  const primaryCountryOfCitizenship = watch('citizenshipInformation.primaryCountryOfCitizenship');

  const visaFreeCountries: string[] = [NodifiEnumValuesCountry.Australia, NodifiEnumValuesCountry.NewZealand, ''];

  const visaNotRequired = visaFreeCountries.includes(primaryCountryOfCitizenship || '');

  const handleSetError = useCallback(
    (error: DateValidationError | null) => {
      switch (error) {
        case 'minDate': {
          setError('citizenshipInformation.visaExpiryDate', {
            message: t('date.future', { ns: 'fields' }),
          });
          break;
        }

        case 'invalidDate': {
          setError('citizenshipInformation.visaExpiryDate', {
            message: t('date.invalid', { ns: 'fields' }),
          });
          break;
        }

        default: {
          clearErrors('citizenshipInformation.visaExpiryDate');
        }
      }
    },
    [setError, clearErrors]
  );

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
                  }}
                  value={value ?? null}
                  options={Object.values(NodifiEnumValuesCountry)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        {!visaNotRequired && (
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

        {!visaNotRequired && (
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
                    onError={handleSetError}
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
