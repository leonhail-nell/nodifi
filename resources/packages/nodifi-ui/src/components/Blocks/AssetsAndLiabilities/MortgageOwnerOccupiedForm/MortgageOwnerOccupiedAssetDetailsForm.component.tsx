import { AddressField, CurrencyField, FieldWrapper, LayoutGrid, ToggleButtonField } from '@/components';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '@/schemas';
import { Stack, ToggleButton, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const MortgageOwnerOccupiedAssetDetailsForm = () => {
  const {
    control,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType>();

  return (
    <Stack spacing={1}>
      <Typography variant={'h3'}>Asset Details</Typography>

      <LayoutGrid columnSpacing={3} breakPoints={{ xs: 12, sm: 3 }}>
        <FieldWrapper
          label={'Asset Value'}
          fieldId={'assetValue'}
          error={!!errors.assetDetails?.assetValue}
          errorMessage={errors.assetDetails?.assetValue?.message}
          renderField={(error, id) => (
            <CurrencyField id={id} control={control} error={error} name={'assetDetails.assetValue'} />
          )}
        />

        <FieldWrapper
          fieldId={'isOwnedOutright'}
          label="Is this property Owned Outright?"
          error={!!errors?.assetDetails?.ownedOutright}
          errorMessage={errors?.assetDetails?.ownedOutright?.message}
          renderField={(_e, id) => (
            <ToggleButtonField id={id} name={'assetDetails.ownedOutright'} control={control} exclusive>
              <ToggleButton value={true}>Yes</ToggleButton>
              <ToggleButton value={false}>No</ToggleButton>
            </ToggleButtonField>
          )}
        />
      </LayoutGrid>

      <AddressField fieldId="address" />
    </Stack>
  );
};
