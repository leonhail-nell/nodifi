import { KeyValue } from '@/components';
import { Grid } from '@mui/material';
import { memo } from 'react';

export const OtherEquipmentInformation = memo((props: { security: App.Data.Applications.PurchaseData }) => {
  const { security } = props;

  return (
    <Grid container spacing={3}>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Serial Number" valueText={security.serialNumber} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Build Date" valueText={security.buildDate} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Hours" valueText={security.hours} />
      </Grid>
    </Grid>
  );
});
