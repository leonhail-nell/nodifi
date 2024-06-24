import { AssetDetailsCardProps, KeyValue } from '@/components';
import { Grid } from '@mui/material';

export function AssetDetailsCard({
  assetType,
  assetSubType,
  electricVehicle,
  vendorType,
  assetCondition,
  assetYear,
  nvic,
}: AssetDetailsCardProps) {
  return (
    <Grid container spacing={2}>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Asset Type'} valueText={assetType || '-'} />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Sub-Type'} valueText={assetSubType || '-'} />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Electric Vehicle'} valueText={electricVehicle || '-'} />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Vendor Type'} valueText={vendorType || '-'} />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Asset Condition'} valueText={assetCondition || '-'} />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'Asset Year'} valueText={assetYear || '-'} />
      </Grid>
      <Grid item md={6} xs={12}>
        <KeyValue keyText={'NVIC'} valueText={nvic?.toUpperCase() || '-'} />
      </Grid>
    </Grid>
  );
}
