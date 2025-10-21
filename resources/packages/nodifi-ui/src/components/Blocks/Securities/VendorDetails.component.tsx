import { Stack, TextField, ToggleButton, Typography } from '@mui/material';
import { EnumsPurchasesVendorType, TypeOfEnumsPurchasesVendorType } from '@nodifi/types';
import { useCallback } from 'react';
import { useFormContext } from 'react-hook-form';
import { SecuritiesEditFormSchemaType, VendorDetailsSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../../common/LayoutGrid/LayoutGridItem';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedPhoneField } from '../../Forms/MaskedPhoneField.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

export interface IVendorDetails {
  vendorDetails: VendorDetailsSchemaType;
}

export const VendorDetails = () => {
  const {
    formState: { errors },
    register,
    control,
    watch,
    setValue,
    getValues,
  } = useFormContext<SecuritiesEditFormSchemaType>();

  const vendorFound = watch('vendorDetails.vendorFound');
  const vendorType = watch('vendorDetails.vendorType');

  const handleVendorFoundChange = useCallback(
    (_: unknown, value: boolean) => {
      if (!value) {
        setValue('vendorDetails', {
          vendorFound: value,
          vendorType: getValues('vendorDetails.vendorType'),
          vendorBusiness: '',
          name: '',
          email: '',
          phone: '',
          vendorAddress: {
            placeId: '',
            streetNumber: '',
            streetName: '',
            streetType: '',
            suburb: '',
            state: '',
            postcode: '',
            fullAddress: '',
          },
        });
      }
    },
    [getValues, setValue]
  );

  const handleVendorTypeChange = useCallback(
    (_: unknown, value: TypeOfEnumsPurchasesVendorType) => {
      if (value === EnumsPurchasesVendorType.Private) {
        setValue('vendorDetails.vendorBusiness', '');
      }
    },
    [setValue]
  );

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
            <ToggleButtonField control={control} name="vendorDetails.vendorFound" onChange={handleVendorFoundChange}>
              <ToggleButton sx={{ flexGrow: 1 }} value={true} data-testid="security-vendor-found-yes">
                Yes
              </ToggleButton>
              <ToggleButton sx={{ flexGrow: 1 }} value={false} data-testid="security-vendor-found-no">
                No
              </ToggleButton>
            </ToggleButtonField>
          )}
        />
        <FieldWrapper
          fieldId={'vendorType'}
          label={'Vendor Type'}
          data-testid="security-vendor-type"
          error={!!errors.vendorDetails?.vendorType}
          errorMessage={errors.vendorDetails?.vendorType?.message}
          renderField={() => (
            <ToggleButtonField control={control} name="vendorDetails.vendorType" onChange={handleVendorTypeChange}>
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
            </ToggleButtonField>
          )}
        />
        {vendorType === EnumsPurchasesVendorType.Dealer && vendorFound && (
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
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
            renderField={(error) => (
              <MaskedPhoneField id={'phone'} control={control} error={error} name={'vendorDetails.phone'} />
            )}
          />
          <LayoutGridItem breakPoints={{ xs: 12, sm: 6 }}>
            <FieldWrapper
              fieldId={'email'}
              label={'Email'}
              data-testid="security-email"
              error={!!errors.vendorDetails?.email}
              errorMessage={errors.vendorDetails?.email?.message}
              renderField={(error) => <TextField id={'email'} error={error} {...register('vendorDetails.email')} />}
            />
          </LayoutGridItem>
          <LayoutGridItem breakPoints={{ xs: 12 }}>
            <AddressField fieldId={'vendorDetails.vendorAddress'} name={'vendorDetails.vendorAddress'} />
          </LayoutGridItem>
        </LayoutGrid>
      )}
    </Stack>
  );
};
