import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { formatNumber } from '@nodifi/utils';
import { format } from 'date-fns';
import { memo } from 'react';
import { DateFormat } from '../../../constants';
import { itemDoesNotExist, itemExists } from '../../../utils';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

export const LeisureGoodsInformation = memo((props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
  const { security } = props;

  return (
    <LayoutGrid spacing={3} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
      {itemDoesNotExist(
        [
          NodifiEnumKindsPurchase.BoatMoared,
          NodifiEnumKindsPurchase.BoatTrailered,
          NodifiEnumKindsPurchase.Jetski,
          NodifiEnumKindsPurchase.MarineEngine,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
        ],
        security.kind?.id
      ) && <KeyValue keyText="VIN" valueText={security.vin} />}

      {itemExists([NodifiEnumKindsPurchase.TrailBikeUnregistered], security.kind?.id) && (
        <KeyValue keyText="Serial Number" valueText={security.serialNumber} />
      )}

      {itemExists(
        [NodifiEnumKindsPurchase.BoatMoared, NodifiEnumKindsPurchase.BoatTrailered, NodifiEnumKindsPurchase.Jetski],
        security.kind?.id
      ) && <KeyValue keyText="HIN" valueText={security.hin} />}

      {itemDoesNotExist(
        [
          NodifiEnumKindsPurchase.CamperTrailer,
          NodifiEnumKindsPurchase.Caravan,
          NodifiEnumKindsPurchase.HorseFloat,
          NodifiEnumKindsPurchase.LightTrailer,
        ],
        security.kind?.id
      ) && <KeyValue keyText="Engine Number" valueText={security.engineNumber} />}

      {itemDoesNotExist(
        [NodifiEnumKindsPurchase.MarineEngine, NodifiEnumKindsPurchase.TrailBikeUnregistered],
        security.kind?.id
      ) && <KeyValue keyText="Registration Number" valueText={security.registrationNumber} />}

      {itemDoesNotExist(
        [NodifiEnumKindsPurchase.MarineEngine, NodifiEnumKindsPurchase.TrailBikeUnregistered],
        security.kind?.id
      ) && <KeyValue keyText="Registration State" valueText={security.registrationState} />}

      <KeyValue
        keyText="Build Date"
        valueText={security.buildDate && format(security.buildDate, DateFormat.MONTH_YEAR)}
      />
      <KeyValue
        keyText="Compliance Date"
        valueText={security.complianceDate && format(security.complianceDate, DateFormat.MONTH_YEAR)}
      />

      {itemExists(
        [
          NodifiEnumKindsPurchase.BoatMoared,
          NodifiEnumKindsPurchase.CamperTrailer,
          NodifiEnumKindsPurchase.Caravan,
          NodifiEnumKindsPurchase.HorseFloat,
          NodifiEnumKindsPurchase.Jetski,
          NodifiEnumKindsPurchase.LightTrailer,
          NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
          NodifiEnumKindsPurchase.Motorhome,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
        ],
        security.kind?.id
      ) && <KeyValue keyText="Colour" valueText={security.colour} />}

      {itemExists(
        [
          NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
          NodifiEnumKindsPurchase.Motorhome,
        ],
        security.kind?.id
      ) && <KeyValue keyText="Transmission" valueText={security.transmission} />}

      {itemExists(
        [
          NodifiEnumKindsPurchase.MotorbikeRoadRegistered,
          NodifiEnumKindsPurchase.TrailBikeUnregistered,
          NodifiEnumKindsPurchase.Motorhome,
        ],
        security.kind?.id
      ) && <KeyValue keyText="Odometer" valueText={formatNumber({ value: security.odometer, unit: 'kilometer' })} />}

      {itemExists(
        [
          NodifiEnumKindsPurchase.BoatMoared,
          NodifiEnumKindsPurchase.BoatTrailered,
          NodifiEnumKindsPurchase.Jetski,
          NodifiEnumKindsPurchase.MarineEngine,
        ],
        security.kind?.id
      ) && <KeyValue keyText="Hours" valueText={formatNumber({ value: security.hours })} />}

      {itemExists([NodifiEnumKindsPurchase.TrailBikeUnregistered], security.kind?.id) && (
        <KeyValue keyText="Fuel Type" valueText={security.fuelType} />
      )}
    </LayoutGrid>
  );
});
