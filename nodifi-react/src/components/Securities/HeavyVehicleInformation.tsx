import { KeyValue } from '@/components';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { itemDoesNotExist } from '@/utils';
import { Grid } from '@mui/material';
import { memo } from 'react';

export const HeavyVehicleInformation = memo((props: { security: App.Data.Applications.PurchaseData }) => {
  const { security } = props;

  return (
    <Grid container spacing={3}>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="VIN" valueText={security.vin} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Engine Number" valueText={security.engineNumber} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Registration Number" valueText={security.registrationNumber} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Registration State" valueText={security.registrationState} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Build Date" valueText={security.buildDate} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Compliance Date" valueText={security.complianceDate} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Colour" valueText={security.colour} />
      </Grid>

      {itemDoesNotExist([NodifiEnumKindsPurchase.TrailerTruck], security.kind?.id) && (
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="Transmission" valueText={security.transmission} />
        </Grid>
      )}

      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Odometer" valueText={security.odometer} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Fuel Type" valueText={security.fuelType} />
      </Grid>
    </Grid>
  );
});
