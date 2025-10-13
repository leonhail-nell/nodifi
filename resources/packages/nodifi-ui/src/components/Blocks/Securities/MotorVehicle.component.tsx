import { Autocomplete, TextField } from '@mui/material';
import { add } from 'date-fns';
import { Controller, useFormContext } from 'react-hook-form';
import {
  bodyTypeOptions,
  fuelTypeOptions,
  maxOdometerValue,
  stateOptions,
  transmissionOptions,
} from '../../../constants';
import { SecuritiesEditFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../../Forms/MaskedNumberField.component';
import { MonthYearField } from '../../Forms/MonthYearField.component';

export const MotorVehicle = () => {
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<SecuritiesEditFormSchemaType>();

  return (
    <LayoutGrid columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 6, md: 3 }}>
      <FieldWrapper
        fieldId={'nvic'}
        label={'NVIC'}
        error={!!errors.additionalInformation?.nvic}
        errorMessage={errors.additionalInformation?.nvic?.message}
        renderField={(error) => <TextField id={'nvic'} error={error} {...register('additionalInformation.nvic')} />}
      />
      <FieldWrapper
        fieldId={'vin'}
        label={'VIN'}
        error={!!errors.additionalInformation?.vin}
        errorMessage={errors.additionalInformation?.vin?.message}
        renderField={(error) => <TextField id={'vin'} error={error} {...register('additionalInformation.vin')} />}
      />
      <FieldWrapper
        fieldId={'engineNumber'}
        label={'Engine Number'}
        error={!!errors.additionalInformation?.engineNumber}
        errorMessage={errors.additionalInformation?.engineNumber?.message}
        renderField={(error) => (
          <TextField id={'engineNumber'} error={error} {...register('additionalInformation.engineNumber')} />
        )}
      />
      <FieldWrapper
        fieldId={'registrationNumber'}
        label={'Registration Number'}
        error={!!errors.additionalInformation?.registrationNumber}
        errorMessage={errors.additionalInformation?.registrationNumber?.message}
        renderField={(error) => (
          <TextField
            id={'registrationNumber'}
            error={error}
            {...register('additionalInformation.registrationNumber')}
          />
        )}
      />
      <FieldWrapper
        fieldId="registrationState"
        label="Registration State"
        error={!!errors.additionalInformation?.registrationState}
        errorMessage={errors.additionalInformation?.registrationState?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name="additionalInformation.registrationState"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id="registrationState"
                onChange={(_, data) => {
                  onChange(data?.value ?? null);
                }}
                value={stateOptions.find((o) => o.value === value) ?? null}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={stateOptions}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
      <FieldWrapper
        fieldId={'buildDate'}
        label={'Build Date'}
        error={!!errors.additionalInformation?.buildDate}
        errorMessage={errors.additionalInformation?.buildDate?.message}
        renderField={(error) => (
          <MonthYearField
            id={'buildDate'}
            name={'additionalInformation.buildDate'}
            control={control}
            error={error}
            maxDate={add(new Date(), { years: 1 })}
          />
        )}
      />
      <FieldWrapper
        fieldId={'complianceDate'}
        label={'Compliance Date'}
        error={!!errors.additionalInformation?.complianceDate}
        errorMessage={errors.additionalInformation?.complianceDate?.message}
        renderField={(error) => (
          <MonthYearField
            id={'complianceDate'}
            name={'additionalInformation.complianceDate'}
            control={control}
            error={error}
            maxDate={add(new Date(), { years: 1 })}
          />
        )}
      />
      <FieldWrapper
        fieldId={'colour'}
        label={'Colour'}
        error={!!errors.additionalInformation?.colour}
        errorMessage={errors.additionalInformation?.colour?.message}
        renderField={(error) => <TextField id={'colour'} error={error} {...register('additionalInformation.colour')} />}
      />
      <FieldWrapper
        fieldId="bodyType"
        label="Body Type"
        error={!!errors.additionalInformation?.bodyType}
        errorMessage={errors.additionalInformation?.bodyType?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name="additionalInformation.bodyType"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id="bodyType"
                onChange={(_, data) => {
                  onChange(data?.value ?? null);
                }}
                value={bodyTypeOptions.find((o) => o.value === value) ?? null}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={bodyTypeOptions}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
      <FieldWrapper
        fieldId="transmission"
        label="Transmission"
        error={!!errors.additionalInformation?.transmission}
        errorMessage={errors.additionalInformation?.transmission?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name="additionalInformation.transmission"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id="transmission"
                onChange={(_, data) => {
                  onChange(data?.value ?? null);
                }}
                value={transmissionOptions.find((o) => o.value === value) ?? null}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={transmissionOptions}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
      <FieldWrapper
        fieldId={'odometer'}
        label={'Odometer'}
        error={!!errors.additionalInformation?.odometer}
        errorMessage={errors.additionalInformation?.odometer?.message}
        renderField={(error) => (
          <MaskedNumberField
            id={'odometer'}
            name={'additionalInformation.odometer'}
            control={control}
            error={error}
            maxValue={maxOdometerValue}
            suffix="km"
          />
        )}
      />
      <FieldWrapper
        fieldId="fuelType"
        label="Fuel Type"
        error={!!errors.additionalInformation?.fuelType}
        errorMessage={errors.additionalInformation?.fuelType?.message}
        renderField={(error) => (
          <Controller
            control={control}
            name="additionalInformation.fuelType"
            render={({ field: { ref, onChange, value, ...field } }) => (
              <Autocomplete
                id="fuelType"
                onChange={(_, data) => {
                  onChange(data?.value ?? null);
                }}
                value={fuelTypeOptions.find((o) => o.value === value) ?? null}
                isOptionEqualToValue={(option, value) => option.value === value.value}
                options={fuelTypeOptions}
                renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
              />
            )}
          />
        )}
      />
    </LayoutGrid>
  );
};
