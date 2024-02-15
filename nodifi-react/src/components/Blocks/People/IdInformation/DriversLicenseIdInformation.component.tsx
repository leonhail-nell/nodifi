import { FieldWrapper, LayoutGrid } from '@/components';
import { DateFormat } from '@/constants';
import { NodifiEnumValuesState } from '@/types/enums';
import { Autocomplete, Box, TextField, Typography } from '@mui/material';
import { DesktopDatePicker } from '@mui/x-date-pickers';
import { Controller, useFormContext } from 'react-hook-form';
import { IdInformationSchemaType } from './IdInformation.schema';

export const DriversLicenseIdInformation = () => {
  const {
    control,
    formState: { errors },
    register,
  } = useFormContext<{ idInformation: IdInformationSchemaType }>();

  return (
    <Box>
      <Box marginBottom={1}>
        <Typography variant="h6">Drivers License</Typography>
      </Box>

      <LayoutGrid container columnSpacing={3} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
        <FieldWrapper
          fieldId={'licenseNumber'}
          label={'License Number'}
          error={!!errors.idInformation?.driversLicense?.licenseNumber}
          errorMessage={errors.idInformation?.message}
          renderField={(error) => (
            <TextField id={'licenseNumber'} error={error} {...register('idInformation.driversLicense.licenseNumber')} />
          )}
        />

        <FieldWrapper
          fieldId={'expiryDate'}
          label={'Expiry Date'}
          error={!!errors.idInformation?.driversLicense?.expiryDate}
          errorMessage={errors.idInformation?.driversLicense?.expiryDate?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="idInformation.driversLicense.expiryDate"
              render={({ field: { value, onChange, ...field } }) => (
                <DesktopDatePicker
                  format={DateFormat.DAY_MONTH_YEAR}
                  value={value ?? null}
                  onChange={(value) => {
                    onChange(value);
                  }}
                  {...field}
                  slotProps={{
                    textField: { error, id: 'expiryDate' },
                  }}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'state'}
          label={'Issuing State'}
          error={!!errors.idInformation?.driversLicense?.state}
          errorMessage={errors.idInformation?.driversLicense?.state?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name="idInformation.driversLicense.state"
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id="state"
                  onChange={(_, data) => {
                    onChange(data);
                  }}
                  value={value ?? null}
                  options={Object.values(NodifiEnumValuesState)}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />

        <FieldWrapper
          fieldId={'cardNumber'}
          label={'Card Number'}
          error={!!errors.idInformation?.driversLicense?.cardNumber}
          errorMessage={errors.idInformation?.driversLicense?.cardNumber?.message}
          renderField={(error) => (
            <TextField id={'cardNumber'} error={error} {...register('idInformation.driversLicense.cardNumber')} />
          )}
        />
      </LayoutGrid>
    </Box>
  );
};
