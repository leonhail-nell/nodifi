import { FieldWrapper, LayoutGrid } from '@/components';
import { DateFormat } from '@/constants';
import { NodifiEnumValuesCountry } from '@/types/enums';
import { Autocomplete, Box, TextField, Typography } from '@mui/material';
import { DateValidationError, DesktopDatePicker } from '@mui/x-date-pickers';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { IdInformationSchemaType } from './IdInformation.schema';

export const PassportIdInformation = () => {
  const {
    control,
    formState: { errors },
    register,
    setError: setFieldError,
    clearErrors,
    watch,
  } = useFormContext<{ idInformation: IdInformationSchemaType }>();

  const handleSetError = useCallback(
    (error: DateValidationError | null) => {
      switch (error) {
        case 'minDate': {
          setFieldError('idInformation.passport.expiryDate', { message: 'Expiry Date must be after issue date' });
          break;
        }

        case 'invalidDate': {
          setFieldError('idInformation.passport.expiryDate', { message: 'Expiry Date is invalid' });
          break;
        }

        default: {
          clearErrors('idInformation.passport.expiryDate');
        }
      }
    },
    [setFieldError, clearErrors]
  );

  const passportIssueDate = watch('idInformation.passport.issueDate');

  return (
    <Box>
      <Box marginBottom={1}>
        <Typography variant="h6">Passport</Typography>
      </Box>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <FieldWrapper
          fieldId={'passportNumber'}
          label={'Passport Number'}
          error={!!errors.idInformation?.driversLicense?.licenseNumber}
          errorMessage={errors.idInformation?.message}
          renderField={(error) => (
            <TextField id={'licenseNumber'} error={error} {...register('idInformation.driversLicense.licenseNumber')} />
          )}
        />

        <FieldWrapper
          fieldId={'countryOfIssue'}
          label={'Country of Issue'}
          error={!!errors.idInformation?.passport?.countryOfIssue}
          errorMessage={errors.idInformation?.passport?.countryOfIssue?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="idInformation.passport.countryOfIssue"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="countryOfIssue"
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
          fieldId={'passportIssueDate'}
          label={'Issue Date'}
          error={!!errors.idInformation?.passport?.issueDate}
          errorMessage={errors.idInformation?.passport?.issueDate?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="idInformation.passport.issueDate"
              render={({ field: { value, onChange, ...field } }) => (
                <DesktopDatePicker
                  format={DateFormat.DAY_MONTH_YEAR}
                  value={value ?? null}
                  onChange={(value) => {
                    onChange(value);
                  }}
                  {...field}
                  slotProps={{
                    textField: { error, id: 'passportIssueDate' },
                  }}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'passportExpiryDate'}
          label={'Expiry Date'}
          error={!!errors.idInformation?.passport?.expiryDate}
          errorMessage={errors.idInformation?.passport?.expiryDate?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="idInformation.passport.expiryDate"
              render={({ field: { value, onChange, ...field } }) => (
                <DesktopDatePicker
                  format={DateFormat.DAY_MONTH_YEAR}
                  value={value ?? null}
                  onChange={(value) => {
                    onChange(value);
                  }}
                  onError={handleSetError}
                  minDate={passportIssueDate}
                  {...field}
                  slotProps={{
                    textField: { error, id: 'passportExpiryDate' },
                  }}
                />
              )}
            />
          )}
        />
      </LayoutGrid>
    </Box>
  );
};
