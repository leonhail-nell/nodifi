import { Stack, ToggleButton, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { AssetsAndLiabilitiesMortgageOwnerOccupiedFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';
import { ToggleButtonField } from '../../Forms/ToggleButtonField.component';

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
          error={!!errors.value}
          errorMessage={errors.value?.message}
          renderField={(error, id) => <CurrencyField id={id} control={control} error={error} name={'value'} />}
        />

        <FieldWrapper
          fieldId={'isOwnedOutright'}
          label="Is this property Owned Outright?"
          error={!!errors?.ownedOutright}
          errorMessage={errors?.ownedOutright?.message}
          renderField={(_e, id) => (
            <ToggleButtonField id={id} name={'ownedOutright'} control={control} exclusive>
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
