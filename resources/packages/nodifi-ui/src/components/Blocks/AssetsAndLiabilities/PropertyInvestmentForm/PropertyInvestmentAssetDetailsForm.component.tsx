import { AddressField, CurrencyField, FieldWrapper, LayoutGrid } from '@/components';
import { AssetsAndLiabilitiesPropertyInvestmentFormSchemaType } from '@/schemas';
import { Stack, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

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
          error={!!errors.assetDetails?.assetValue}
          errorMessage={errors.assetDetails?.assetValue?.message}
          renderField={(error, id) => (
            <CurrencyField id={id} control={control} error={error} name={'assetDetails.assetValue'} />
          )}
        />
      </LayoutGrid>

      <AddressField fieldId="address" />
    </Stack>
  );
};
