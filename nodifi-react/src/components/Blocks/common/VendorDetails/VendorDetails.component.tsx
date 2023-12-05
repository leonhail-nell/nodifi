import { FieldWrapper, VendorDetailsSchema } from '@/components';
import { Box, Grid, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { isNull } from 'lodash';
import { Controller, useFormContext } from 'react-hook-form';

export type VendorDetails = {
  vendorDetails: VendorDetailsSchema;
};

export const VendorDetails = () => {
  const {
    formState: { errors },
    register,
    control,
  } = useFormContext<{ vendorDetails: VendorDetailsSchema }>();

  return (
    <>
      <Box marginBottom={2}>
        <Typography variant={'h3'}>Vendor Details</Typography>
      </Box>
      <Grid container columnSpacing={3} rowSpacing={1}>
        <Grid item xs={12} sm={6} md={3}>
          <FieldWrapper
            fieldId={'vendorFound'}
            label={'Vendor Found'}
            error={!!errors.vendorDetails?.vendorFound}
            errorMessage={errors.vendorDetails?.vendorFound?.message}
            renderField={() => (
              <Controller
                control={control}
                name="vendorDetails.vendorFound"
                render={({ field: { onChange, value, ...field } }) => (
                  <ToggleButtonGroup
                    {...field}
                    value={value}
                    onChange={(_e, d) => (isNull(d) ? undefined : onChange(d))}
                    exclusive
                    fullWidth
                  >
                    <ToggleButton sx={{ flexGrow: 1 }} value={true}>
                      Yes
                    </ToggleButton>
                    <ToggleButton sx={{ flexGrow: 1 }} value={false}>
                      No
                    </ToggleButton>
                  </ToggleButtonGroup>
                )}
              />
            )}
          />
        </Grid>
        <Grid item xs={12} sm={6} md={3}>
          <FieldWrapper
            fieldId={'name'}
            label={'Name'}
            error={!!errors.vendorDetails?.name}
            errorMessage={errors.vendorDetails?.name?.message}
            renderField={(error) => <TextField id={'name'} error={error} {...register('vendorDetails.name')} />}
          />
        </Grid>
        <Grid item xs={12} sm={6} md={3}>
          <FieldWrapper
            fieldId={'phone'}
            label={'Phone'}
            error={!!errors.vendorDetails?.phone}
            errorMessage={errors.vendorDetails?.phone?.message}
            renderField={(error) => <TextField id={'phone'} error={error} {...register('vendorDetails.phone')} />}
          />
        </Grid>
        <Grid item xs={12} sm={6} md={3}>
          <FieldWrapper
            fieldId={'email'}
            label={'Email'}
            error={!!errors.vendorDetails?.email}
            errorMessage={errors.vendorDetails?.email?.message}
            renderField={(error) => <TextField id={'email'} error={error} {...register('vendorDetails.email')} />}
          />
        </Grid>
      </Grid>
    </>
  );
};
