import { Autocomplete, TextField } from '@mui/material';
import Grid from '@mui/material/Grid2';
import { useEffect } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { stateOptions } from '../../../constants';
import { AddressFieldFormSchemaType } from '../../../schemas';
import { LayoutGridProps } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper } from '../FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../MaskedNumberField.component';

export interface ManualAddressFormProps {
  name: string;
  breakPoints?: LayoutGridProps['breakPoints'];
}

export const ManualAddressForm = ({ name, breakPoints = { xs: 12, sm: 6, md: 3 } }: ManualAddressFormProps) => {
  const {
    formState: { errors },
    control,
    register,
    watch,
    setValue,
  } = useFormContext<{ [key: string]: AddressFieldFormSchemaType }>();

  useEffect(() => {
    const subscription = watch((_, { name, type }) => {
      const addressField = [
        `${name}.streetNumber`,
        `${name}.streetName`,
        `${name}.streetType`,
        `${name}.suburb`,
        `${name}.state`,
        `${name}.postcode`,
      ];

      if (addressField.includes(name || '') && type === 'change') {
        setValue(`${name}.fullAddress`, '');
        setValue(`${name}.placeId`, '');
      }
    });
    return () => subscription.unsubscribe();
  }, [watch, setValue]);

  return (
    <Grid container columnSpacing={3} rowSpacing={1} data-testid="manual-address-form">
      <Grid size={{ ...breakPoints }}>
        <FieldWrapper
          fieldId={'streetNumber'}
          label={'Street Number'}
          error={!!errors[name]?.streetNumber}
          errorMessage={errors[name]?.streetNumber?.message}
          renderField={(error) => <TextField id={'streetNumber'} {...register(`${name}.streetNumber`)} error={error} />}
        />
      </Grid>

      <Grid size={{ ...breakPoints }}>
        <FieldWrapper
          fieldId={'streetName'}
          label={'Street Name'}
          error={!!errors[name]?.streetName}
          errorMessage={errors[name]?.streetName?.message}
          renderField={(error) => <TextField id={'streetName'} {...register(`${name}.streetName`)} error={error} />}
        />
      </Grid>

      <Grid size={{ ...breakPoints }}>
        <FieldWrapper
          fieldId={'streetType'}
          label={'Street Type'}
          error={!!errors[name]?.streetType}
          errorMessage={errors[name]?.streetType?.message}
          renderField={(error) => <TextField id={'streetType'} {...register(`${name}.streetType`)} error={error} />}
        />
      </Grid>

      <Grid size={{ ...breakPoints }}>
        <FieldWrapper
          fieldId={'suburb'}
          label={'Suburb'}
          error={!!errors[name]?.suburb}
          errorMessage={errors[name]?.suburb?.message}
          renderField={(error) => <TextField id={'suburb'} {...register(`${name}.suburb`)} error={error} />}
        />
      </Grid>

      <Grid size={{ ...breakPoints }}>
        <FieldWrapper
          fieldId={'state'}
          label={'State'}
          error={!!errors[name]?.state}
          errorMessage={errors[name]?.state?.message}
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
                  value={stateOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={stateOptions}
                  fullWidth
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </Grid>

      <Grid size={{ ...breakPoints }}>
        <FieldWrapper
          fieldId={'postcode'}
          label={'Postcode'}
          error={!!errors[name]?.postcode}
          errorMessage={errors[name]?.postcode?.message}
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
    </Grid>
  );
};
