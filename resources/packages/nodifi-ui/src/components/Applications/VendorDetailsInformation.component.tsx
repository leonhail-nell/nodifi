import { Stack, Typography } from '@mui/material';
import { formatPhoneWithPattern } from '@nodifi/utils';
import { memo } from 'react';
import { KeyValue } from '../common/KeyValue.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const VendorDetailsInformation = memo((props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
  const { security } = props;

  return (
    <Stack spacing={1}>
      <Typography variant="body2">Vendor Details</Typography>

      <LayoutGrid spacing={3} breakPoints={{ xs: 12, sm: 2 }}>
        <KeyValue keyText="Name" valueText={security.vendorName} />
        <KeyValue keyText="Number" valueText={formatPhoneWithPattern(security.vendorPhone)} />
        <KeyValue keyText="Email" valueText={security.vendorEmail} />
      </LayoutGrid>
    </Stack>
  );
});
