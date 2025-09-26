import { Button, FormHelperText } from '@mui/material';
import { useCallback, useState } from 'react';
import { useFormContext } from 'react-hook-form';
import { AddressFieldFormSchemaType } from '../../../schemas';
import { LayoutGridProps } from '../../common/LayoutGrid/LayoutGrid';
import { FieldWrapper, FieldWrapperProps } from '../FieldWrapper/FieldWrapper.component';
import { AddressAutocomplete } from './AddressAutocomplete.component';
import { ManualAddressForm } from './ManualAddressForm.component';

const ADDRESS_FIELD_DEFAULT = 'address';

export interface AddressFieldProps extends FieldWrapperProps {
  name?: string;
  breakPoints?: LayoutGridProps['breakPoints'];
  showManualAddress?: boolean;
}

export const AddressField = ({
  name = ADDRESS_FIELD_DEFAULT,
  label = 'Address',
  breakPoints,
  showManualAddress,
  ...rest
}: AddressFieldProps) => {
  const [manualEntry, setManualEntry] = useState(showManualAddress || false);
  const { watch, setValue } = useFormContext<{ [key: string]: AddressFieldFormSchemaType }>();

  const addressUpdate = useCallback(
    (addressDetails: App.Google.Data.AutocompleteAddress | undefined) => {
      setValue(`${name}.streetNumber`, addressDetails?.streetNumber ?? '', { shouldDirty: true });
      setValue(`${name}.streetName`, addressDetails?.streetName ?? '', { shouldDirty: true });
      setValue(`${name}.streetType`, addressDetails?.streetType ?? '', { shouldDirty: true });
      setValue(`${name}.suburb`, addressDetails?.suburb ?? '', { shouldDirty: true });
      setValue(`${name}.postcode`, addressDetails?.postcode ?? '', { shouldDirty: true });
      setValue(`${name}.state`, addressDetails?.state ?? '', { shouldDirty: true });
      setValue(`${name}.fullAddress`, addressDetails?.fullAddress ?? '', { shouldDirty: true });
      setValue(`${name}.placeId`, addressDetails?.id ?? '', { shouldDirty: true });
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
        <>
          {manualEntry ? (
            <ManualAddressForm name={name} breakPoints={breakPoints} />
          ) : (
            <AddressAutocomplete
              addressUpdate={addressUpdate}
              currentSelection={
                currentSelectionFull && currentSelectionId
                  ? { placeId: currentSelectionId, description: currentSelectionFull }
                  : { placeId: '', description: currentSelectionFull || '' }
              }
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
