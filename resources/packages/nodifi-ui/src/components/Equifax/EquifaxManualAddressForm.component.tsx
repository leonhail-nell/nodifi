import { Autocomplete, TextField } from '@mui/material';
import Grid from '@mui/material/Grid2';
import { get } from 'lodash';
import { useEffect, useMemo } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { EquifaxCountryCodeOptions, EquifaxStateOptions, EquifaxStreetTypeOptions } from '../../constants';
import { EquifaxAddressFieldFormSchemaType } from '../../schemas';
import { LayoutGridProps } from '../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../Forms/MaskedNumberField.component';
export interface EquifaxManualAddressFormProps {
  name: string;
  breakPoints?: LayoutGridProps['breakPoints'];
}

export const EquifaxManualAddressForm = ({
  name,
  breakPoints = { xs: 12, sm: 6, md: 3 },
}: EquifaxManualAddressFormProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
    setValue,
  } = useFormContext<{ [key: string]: EquifaxAddressFieldFormSchemaType }>();

  const getErrors = useMemo(() => get(errors, name), [name, errors]);

  useEffect(() => {
    const subscription = watch((_, { name, type }) => {
      const addressField = [
        `${name}.streetNumber`,
        `${name}.streetName`,
        `${name}.streetType`,
        `${name}.suburb`,
        `${name}.state`,
        `${name}.postcode`,
        `${name}.countryCode`,
        `${name}.unitNumber`,
      ];

      if (addressField.includes(name || '') && type === 'change') {
        setValue(`${name}.fullAddress`, '');
        setValue(`${name}.placeId`, '');
      }
    });
    return () => subscription.unsubscribe();
  }, [watch, setValue]);

  return (
    <Grid container columnSpacing={3} rowSpacing={1}>
      <Grid size={breakPoints}>
        <FieldWrapper
          fieldId={'unitNumber'}
          label={'Unit Number'}
          error={!!getErrors?.unitNumber}
          errorMessage={getErrors?.unitNumber?.message}
          renderField={(error) => <TextField id={'unitNumber'} {...register(`${name}.unitNumber`)} error={error} />}
        />
      </Grid>

      <Grid size={breakPoints}>
        <FieldWrapper
          fieldId={'streetNumber'}
          label={'Street Number'}
          error={!!getErrors?.streetNumber}
          errorMessage={getErrors?.streetNumber?.message}
          renderField={(error) => <TextField id={'streetNumber'} {...register(`${name}.streetNumber`)} error={error} />}
        />
      </Grid>

      <Grid size={breakPoints}>
        <FieldWrapper
          fieldId={'streetName'}
          label={'Street Name'}
          error={!!getErrors?.streetName}
          errorMessage={getErrors?.streetName?.message}
          renderField={(error) => <TextField id={'streetName'} {...register(`${name}.streetName`)} error={error} />}
        />
      </Grid>

      <Grid size={breakPoints}>
        <FieldWrapper
          fieldId={'streetType'}
          label={'Street Type'}
          error={!!getErrors?.streetType}
          errorMessage={getErrors?.streetType?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={`${name}.streetType`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'streetType'}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={EquifaxStreetTypeOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={EquifaxStreetTypeOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </Grid>

      <Grid size={breakPoints}>
        <FieldWrapper
          fieldId={'suburb'}
          label={'Suburb'}
          error={!!getErrors?.suburb}
          errorMessage={getErrors?.suburb?.message}
          renderField={(error) => <TextField id={'suburb'} {...register(`${name}.suburb`)} error={error} />}
        />
      </Grid>

      <Grid size={breakPoints}>
        <FieldWrapper
          fieldId={'state'}
          label={'State'}
          error={!!getErrors?.state}
          errorMessage={getErrors?.state?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={`${name}.state`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'state'}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={EquifaxStateOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={EquifaxStateOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </Grid>

      <Grid size={breakPoints}>
        <FieldWrapper
          fieldId={'postcode'}
          label={'Postcode'}
          error={!!getErrors?.postcode}
          errorMessage={getErrors?.postcode?.message}
          renderField={(error) => (
            <MaskedNumberField
              id={'postcode'}
              name={`${name}.postcode`}
              control={control}
              error={error}
              maxValue={9999}
              thousandSeparator={''}
              allowLeadingZeros
              leftAligned
            />
          )}
        />
      </Grid>

      <Grid size={breakPoints}>
        <FieldWrapper
          fieldId={'countryCode'}
          label={'Country Code'}
          error={!!getErrors?.countryCode}
          errorMessage={getErrors?.countryCode?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={`${name}.countryCode`}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'countryCode'}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  value={EquifaxCountryCodeOptions.find((o) => o.value === value)}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={EquifaxCountryCodeOptions}
                  disableClearable
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </Grid>
    </Grid>
  );
};
