import { Stack, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '../../../schemas';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { CurrencyField } from '../../Forms/CurrencyField.component';
import { FieldWrapper } from '../../Forms/FieldWrapper/FieldWrapper.component';

export const PropertyInvestmentAssetDetailsForm = () => {
  const {
    control,
    formState: { errors },
  } = useFormContext<AssetsAndLiabilitiesPropertyInvestmentFormSchemaType>();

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
      </LayoutGrid>

      <AddressField fieldId="address" />
    </Stack>
  );
};
