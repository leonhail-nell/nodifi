import { Stack, Typography } from '@mui/material';
import { AddressField } from '../../Forms/AddressField/AddressField.component';
import { RealEstatePurchasePriceAndValuation } from './RealEstatePurchasePriceAndValuation.component';

export const RealEstateAssetForm = () => {
  return (
    <Stack spacing={2}>
      <Typography variant={'h3'}>Asset Details</Typography>

      <AddressField fieldId={'propertyAddress'} name={'propertyAddress'} label={'Address'} />

      <RealEstatePurchasePriceAndValuation />
    </Stack>
  );
};
