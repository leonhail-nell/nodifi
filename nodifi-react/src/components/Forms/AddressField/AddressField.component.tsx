import {
  AddressAutocomplete,
  AddressFieldFormSchemaType,
  FieldWrapper,
  FieldWrapperProps,
  ManualAddressForm,
} from '@/components';
import { Button, FormHelperText } from '@mui/material';
import { useCallback, useState } from 'react';
import { useFormContext } from 'react-hook-form';

export type AddressField = {
  address: AddressFieldFormSchemaType;
};

export const AddressField = ({ label = 'Address', ...rest }: FieldWrapperProps) => {
  const [manualEntry, setManualEntry] = useState(false);
  const { watch, setValue } = useFormContext<{ address: AddressFieldFormSchemaType }>();

  const addressUpdate = useCallback(
    (addressDetails: App.Google.Data.AutocompleteAddress | undefined) => {
      setValue('address.streetNumber', addressDetails?.streetNumber ?? '');
      setValue('address.streetName', addressDetails?.streetName ?? '');
      setValue('address.streetType', addressDetails?.streetType ?? '');
      setValue('address.suburb', addressDetails?.suburb ?? '');
      setValue('address.postcode', addressDetails?.postcode ?? '');
      setValue('address.state', addressDetails?.state ?? '');
      setValue('address.fullAddress', addressDetails?.fullAddress ?? '');
      setValue('address.placeId', addressDetails?.id ?? '');
    },
    [setValue]
  );

  const currentSelectionId = watch('address.placeId', '') ?? '';
  const currentSelectionFull = watch('address.fullAddress', '') ?? '';

  return (
    <FieldWrapper
      label={manualEntry ? '' : label}
      {...rest}
      disableHelperText
      renderField={() => (
        <>
          {manualEntry ? (
            <ManualAddressForm />
          ) : (
            <AddressAutocomplete
              addressUpdate={addressUpdate}
              currentSelection={{ placeId: currentSelectionId, description: currentSelectionFull }}
            />
          )}
          <FormHelperText id={'addressFieldHelper'} sx={{ margin: 0 }}>
            <Button variant={'text'} color={'info'} size={'small'} onClick={() => setManualEntry(!manualEntry)}>
              {manualEntry ? 'Show Autocomplete Address' : 'Show Manual Address'}
            </Button>
          </FormHelperText>
        </>
      )}
    />
  );
};
