import { KeyValue } from '@/components';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { itemDoesNotExist, itemExists } from '@/utils';
import { Grid } from '@mui/material';
import { memo } from 'react';

export const LeisureGoodsInformation = memo((props: { security: App.Data.Applications.PurchaseData }) => {
  const { security } = props;

  return (
    <Grid container spacing={3}>
      {itemDoesNotExist(
        [
          NodifiEnumKindsPurchase.BoatMoared,
          NodifiEnumKindsPurchase.BoatTrailered,
          NodifiEnumKindsPurchase.Jetski,
          NodifiEnumKindsPurchase.MarineEngine,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
        ],
        security.kind?.id
      ) && (
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="VIN" valueText={security.vin} />
        </Grid>
      )}

      {itemExists([NodifiEnumKindsPurchase.TrailBikeUnregistered], security.kind?.id) && (
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="Serial Number" valueText={security.serialNumber} />
        </Grid>
      )}

      {itemExists(
        [NodifiEnumKindsPurchase.BoatMoared, NodifiEnumKindsPurchase.BoatTrailered, NodifiEnumKindsPurchase.Jetski],
        security.kind?.id
      ) && (
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="HIN" valueText={security.hin} />
        </Grid>
      )}

      {itemDoesNotExist(
        [
          NodifiEnumKindsPurchase.CamperTrailer,
          NodifiEnumKindsPurchase.Caravan,
          NodifiEnumKindsPurchase.HorseFloat,
          NodifiEnumKindsPurchase.LightTrailer,
        ],
        security.kind?.id
      ) && (
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="Engine Number" valueText={security.engineNumber} />
        </Grid>
      )}

      {itemDoesNotExist(
        [NodifiEnumKindsPurchase.MarineEngine, NodifiEnumKindsPurchase.TrailBikeUnregistered],
        security.kind?.id
      ) && (
        <>
          <Grid item xs={12} sm={2}>
            <KeyValue keyText="Registration Number" valueText={security.registrationNumber} />
          </Grid>
          <Grid item xs={12} sm={2}>
            <KeyValue keyText="Registration State" valueText={security.registrationState} />
          </Grid>
        </>
      )}

      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Build Date" valueText={security.buildDate} />
      </Grid>
      <Grid item xs={12} sm={2}>
        <KeyValue keyText="Compliance Date" valueText={security.complianceDate} />
      </Grid>

      {itemExists([NodifiEnumKindsPurchase.MarineEngine], security.kind?.id) && (
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="Colour" valueText={security.colour} />
        </Grid>
      )}

      {itemExists(
        [
          NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
          NodifiEnumKindsPurchase.Motorhome,
        ],
        security.kind?.id
      ) && (
        <>
          <Grid item xs={12} sm={2}>
            <KeyValue keyText="Transmission" valueText={security.transmission} />
          </Grid>
          <Grid item xs={12} sm={2}>
            <KeyValue keyText="Odometer" valueText={security.odometer} />
          </Grid>
        </>
      )}

      {itemExists(
        [
          NodifiEnumKindsPurchase.BoatMoared,
          NodifiEnumKindsPurchase.BoatTrailered,
          NodifiEnumKindsPurchase.Jetski,
          NodifiEnumKindsPurchase.MarineEngine,
        ],
        security.kind?.id
      ) && (
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="Hours" valueText={security.hours} />
        </Grid>
      )}

      {itemExists([NodifiEnumKindsPurchase.TrailBikeUnregistered], security.kind?.id) && (
        <Grid item xs={12} sm={2}>
          <KeyValue keyText="Fuel Type" valueText={security.fuelType} />
        </Grid>
      )}
    </Grid>
  );
});
