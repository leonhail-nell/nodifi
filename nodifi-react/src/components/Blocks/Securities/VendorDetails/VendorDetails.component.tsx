import { FieldWrapper, LayoutGrid, LayoutGridItem } from '@/components';
import { VendorDetailsSchemaType } from '@/schemas';
import { EnumsPurchasesVendorType } from '@/types/enums';
import { Stack, TextField, ToggleButton, ToggleButtonGroup, Typography } from '@mui/material';
import { isNull } from 'lodash';
import { useEffect } from 'react';
import { Controller, useFormContext } from 'react-hook-form';

export type VendorDetails = {
  vendorDetails: VendorDetailsSchemaType;
};

export const VendorDetails = () => {
  const {
    formState: { errors },
    register,
    control,
    reset,
    watch,
    getValues,
    setValue,
  } = useFormContext<{ vendorDetails: VendorDetailsSchemaType }>();

  const vendorFound = watch('vendorDetails.vendorFound');
  const vendorType = watch('vendorDetails.vendorType');

  useEffect(() => {
    if (!vendorFound) {
      reset({
        vendorDetails: {
          ...getValues('vendorDetails'),
          vendorBusiness: '',
          name: '',
          email: '',
          phone: '',
          vendorAddress: '',
        },
      });
    }
    if (vendorType === EnumsPurchasesVendorType.Private) {
      setValue('vendorDetails.vendorBusiness', '');
    }
  }, [vendorFound, vendorType, getValues, reset, setValue]);

  return (
    <Stack spacing={2}>
      <Typography variant="h3">Vendor Details</Typography>

      <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          fieldId={'vendorFound'}
          label={'Vendor Found'}
          data-testid="security-vendor-found"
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
                  <ToggleButton sx={{ flexGrow: 1 }} value={true} data-testid="security-vendor-found-yes">
                    Yes
                  </ToggleButton>
                  <ToggleButton sx={{ flexGrow: 1 }} value={false} data-testid="security-vendor-found-no">
                    No
                  </ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          )}
        />
        <FieldWrapper
          fieldId={'vendorType'}
          label={'Vendor Type'}
          data-testid="security-vendor-type"
          error={!!errors.vendorDetails?.vendorType}
          errorMessage={errors.vendorDetails?.vendorType?.message}
          renderField={() => (
            <Controller
              control={control}
              name="vendorDetails.vendorType"
              render={({ field: { onChange, value, ...field } }) => (
                <ToggleButtonGroup
                  {...field}
                  value={value}
                  onChange={(_e, d) => (isNull(d) ? undefined : onChange(d))}
                  exclusive
                  fullWidth
                >
                  <ToggleButton
                    sx={{ flexGrow: 1 }}
                    value={EnumsPurchasesVendorType.Dealer}
                    data-testid={`security-vendor-type-${EnumsPurchasesVendorType.Dealer}`}
                  >
                    {EnumsPurchasesVendorType.Dealer}
                  </ToggleButton>
                  <ToggleButton
                    sx={{ flexGrow: 1 }}
                    value={EnumsPurchasesVendorType.Private}
                    data-testid={`security-vendor-type-${EnumsPurchasesVendorType.Private}`}
                  >
                    {EnumsPurchasesVendorType.Private}
                  </ToggleButton>
                </ToggleButtonGroup>
              )}
            />
          )}
        />
        {vendorType === EnumsPurchasesVendorType.Dealer && vendorFound && (
          <LayoutGridItem xs={12} sm={6}>
            <FieldWrapper
              fieldId={'vendorBusiness'}
              label={'Dealership Name'}
              data-testid="security-vendor-business"
              error={!!errors.vendorDetails?.vendorBusiness}
              errorMessage={errors.vendorDetails?.vendorBusiness?.message}
              renderField={(error) => (
                <TextField id={'vendorBusiness'} error={error} {...register('vendorDetails.vendorBusiness')} />
              )}
            />
          </LayoutGridItem>
        )}
      </LayoutGrid>
      {vendorFound && (
        <LayoutGrid container columnSpacing={3} rowSpacing={1} breakPoints={{ xs: 12, sm: 3 }}>
          <FieldWrapper
            fieldId={'name'}
            label={'Contact Name'}
            data-testid="security-name"
            error={!!errors.vendorDetails?.name}
            errorMessage={errors.vendorDetails?.name?.message}
            renderField={(error) => <TextField id={'name'} error={error} {...register('vendorDetails.name')} />}
          />
          <FieldWrapper
            fieldId={'phone'}
            label={'Phone'}
            data-testid="security-phone"
            error={!!errors.vendorDetails?.phone}
            errorMessage={errors.vendorDetails?.phone?.message}
            renderField={(error) => <TextField id={'phone'} error={error} {...register('vendorDetails.phone')} />}
          />
          <LayoutGridItem xs={12} sm={6}>
            <FieldWrapper
              fieldId={'email'}
              label={'Email'}
              data-testid="security-email"
              error={!!errors.vendorDetails?.email}
              errorMessage={errors.vendorDetails?.email?.message}
              renderField={(error) => <TextField id={'email'} error={error} {...register('vendorDetails.email')} />}
            />
          </LayoutGridItem>
          <LayoutGridItem xs={12}>
            <FieldWrapper
              fieldId={'vendorAddress'}
              label={'Address'}
              data-testid="security-address"
              error={!!errors.vendorDetails?.vendorAddress}
              errorMessage={errors.vendorDetails?.vendorAddress?.message}
              renderField={(error) => (
                <TextField id={'vendorAddress'} error={error} {...register('vendorDetails.vendorAddress')} />
              )}
            />
          </LayoutGridItem>
        </LayoutGrid>
      )}
    </Stack>
  );
};
