import { Button, FormHelperText, Stack } from '@mui/material';
import { useCallback, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { EquifaxAddressFieldFormSchemaType } from '../../schemas';
import { LayoutGridProps } from '../common/LayoutGrid/LayoutGrid';
import { AddressAutocomplete } from '../Forms/AddressField/AddressAutocomplete.component';
import { FieldWrapper, FieldWrapperProps } from '../Forms/FieldWrapper/FieldWrapper.component';
import { EquifaxManualAddressForm } from './EquifaxManualAddressForm.component';

const ADDRESS_FIELD_DEFAULT = 'address';

export interface EquifaxAddressFielddProps extends FieldWrapperProps {
  name?: string;
  breakPoints?: LayoutGridProps['breakPoints'];
}

export const EquifaxAddressField = ({
  name = ADDRESS_FIELD_DEFAULT,
  label = 'Address',
  breakPoints,
  ...rest
}: EquifaxAddressFielddProps) => {
  const [manualEntry, setManualEntry] = useState(true);
  const { watch, setValue } = useFormContext<{ [key: string]: EquifaxAddressFieldFormSchemaType }>();

  const addressUpdate = useCallback(
    (addressDetails: App.Google.Data.AutocompleteAddress | undefined) => {
      setValue(`${name}.streetNumber`, addressDetails?.streetNumber ?? '');
      setValue(`${name}.streetName`, addressDetails?.streetName ?? '');
      setValue(`${name}.streetType`, addressDetails?.streetType ?? '');
      setValue(`${name}.suburb`, addressDetails?.suburb ?? '');
      setValue(`${name}.postcode`, addressDetails?.postcode ?? '');
      setValue(`${name}.state`, addressDetails?.state ?? '');
      setValue(`${name}.fullAddress`, addressDetails?.fullAddress ?? '');
      setValue(`${name}.placeId`, addressDetails?.id ?? '');
      setValue(`${name}.countryCode`, addressDetails?.countryCode ?? '');
      setValue(`${name}.unitNumber`, addressDetails?.unitNumber ?? '');
    },
    [setValue, name]
  );

  const currentSelectionId = watch(`${name}.placeId`);
  const currentSelectionFull = watch(`${name}.fullAddress`);

  return (
    <FieldWrapper
      label={label}
      disableHelperText
      {...rest}
      renderField={() => (
        <Stack data-testid={`${name}-container`}>
          {manualEntry ? (
            <EquifaxManualAddressForm name={name} breakPoints={breakPoints} />
          ) : (
            <AddressAutocomplete
              addressUpdate={addressUpdate}
              currentSelection={
                currentSelectionFull && currentSelectionId
                  ? { placeId: currentSelectionId, description: currentSelectionFull }
                  : null
              }
            />
          )}
          {/*
              NOTE: disabling autocomplete for the meantime while looking for solution
              regarding State and StreetType mapping.
          */}
          {false && (
            <Stack direction={'row'} spacing={2} alignItems={'center'}>
              <FormHelperText id={'addressFieldHelper'} sx={{ margin: 0 }}>
                <Button variant={'text'} color={'info'} size={'small'} onClick={() => setManualEntry(!manualEntry)}>
                  {manualEntry ? 'Show Autocomplete Address' : 'Show Manual Address'}
                </Button>
              </FormHelperText>
              {!!rest.error && (
                <FormHelperText error={!!rest.error} sx={{ margin: 0 }}>
                  {rest.errorMessage}
                </FormHelperText>
              )}
            </Stack>
          )}
        </Stack>
      )}
    />
  );
};
