import { AddressField } from '@/components/Forms';
import { LayoutGrid } from '@/components/common';
import { Stack, Typography } from '@mui/material';

export const IndividualIncomePropertyAddress = () => {
  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Property Address</Typography>

      <LayoutGrid container breakPoints={{ xs: 12 }}>
        <AddressField name={'propertyAddress'} fieldId={'address'} label={'Address'} />
      </LayoutGrid>
    </Stack>
  );
};
