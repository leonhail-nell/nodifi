import { AddressFieldFormSchemaType, FieldWrapper, MaskedNumberField } from '@/components';
import { stateOptions } from '@/constants';
import { Autocomplete, Grid, TextField } from '@mui/material';
import { useCallback } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export const ManualAddressForm = () => {
  const {
    formState: { errors, isDirty },
    control,
    register,
    setValue,
  } = useFormContext<{ address: AddressFieldFormSchemaType }>();

  const checkDirty = useCallback(() => {
    if (isDirty) {
      setValue('address.placeId', '');
      setValue('address.fullAddress', '');
    }
  }, [isDirty, setValue]);

  return (
    <Grid container columnSpacing={3} rowSpacing={1}>
      <Grid item xs={12} sm={6} md={3} sx={{ containerType: 'inline-size' }}>
        <FieldWrapper
          fieldId={'streetNumber'}
          label={'Street Number'}
          error={!!errors.address?.streetNumber}
          errorMessage={errors.address?.streetNumber?.message}
          renderField={(error) => (
            <TextField id={'streetNumber'} {...register('address.streetNumber')} onBlur={checkDirty} error={error} />
          )}
        />
      </Grid>

      <Grid item xs={12} sm={6} md={3} sx={{ containerType: 'inline-size' }}>
        <FieldWrapper
          fieldId={'streetName'}
          label={'Street Name'}
          error={!!errors.address?.streetName}
          errorMessage={errors.address?.streetName?.message}
          renderField={(error) => (
            <TextField id={'streetName'} {...register('address.streetName')} onBlur={checkDirty} error={error} />
          )}
        />
      </Grid>

      <Grid item xs={12} sm={6} md={3} sx={{ containerType: 'inline-size' }}>
        <FieldWrapper
          fieldId={'streetType'}
          label={'Street Type'}
          error={!!errors.address?.streetType}
          errorMessage={errors.address?.streetType?.message}
          renderField={(error) => (
            <TextField id={'streetType'} {...register('address.streetType')} onBlur={checkDirty} error={error} />
          )}
        />
      </Grid>

      <Grid item xs={12} sm={6} md={3} sx={{ containerType: 'inline-size' }}>
        <FieldWrapper
          fieldId={'suburb'}
          label={'Suburb'}
          error={!!errors.address?.state}
          errorMessage={errors.address?.state?.message}
          renderField={(error) => (
            <TextField id={'suburb'} {...register('address.suburb')} onBlur={checkDirty} error={error} />
          )}
        />
      </Grid>

      <Grid item xs={12} sm={6} md={3} sx={{ containerType: 'inline-size' }}>
        <FieldWrapper
          fieldId={'state'}
          label={'State'}
          error={!!errors.address?.state}
          errorMessage={errors.address?.state?.message}
          renderField={(error) => (
            <Controller
              control={control}
              name={'address.state'}
              render={({ field: { ref, onChange, value, ...field } }) => (
                <Autocomplete
                  id={'state'}
                  onChange={(_, data) => {
                    onChange(data?.value);
                  }}
                  onBlur={checkDirty}
                  value={stateOptions.find((o) => o.value === value) ?? null}
                  isOptionEqualToValue={(option, value) => option.value === value.value}
                  options={stateOptions}
                  renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                />
              )}
            />
          )}
        />
      </Grid>

      <Grid item xs={12} sm={6} md={3} sx={{ containerType: 'inline-size' }}>
        <FieldWrapper
          fieldId={'postcode'}
          label={'Postcode'}
          error={!!errors.address?.postcode}
          errorMessage={errors.address?.postcode?.message}
          renderField={(error) => (
            <MaskedNumberField
              id={'postcode'}
              name={'address.postcode'}
              control={control}
              error={error}
              maxValue={9999}
              thousandSeparator={''}
              allowLeadingZeros
              leftAligned
              onBlur={checkDirty}
            />
          )}
        />
      </Grid>
    </Grid>
  );
};
