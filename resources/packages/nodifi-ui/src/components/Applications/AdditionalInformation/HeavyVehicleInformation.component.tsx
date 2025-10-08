import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { formatNumber } from '@nodifi/utils';
import { format } from 'date-fns';
import { memo } from 'react';
import { DateFormat } from '../../../constants';
import { itemDoesNotExist } from '../../../utils';
import { KeyValue } from '../../common/KeyValue.component';
import { LayoutGrid } from '../../common/LayoutGrid/LayoutGrid';

export const HeavyVehicleInformation = memo((props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
  const { security } = props;

  return (
    <LayoutGrid spacing={3} breakPoints={{ xs: 12, sm: 4, md: 3, lg: 2 }}>
      <KeyValue keyText="VIN" valueText={security.vin} />
      <KeyValue keyText="Engine Number" valueText={security.engineNumber} />
      <KeyValue keyText="Registration Number" valueText={security.registrationNumber} />
      <KeyValue keyText="Registration State" valueText={security.registrationState} />
      <KeyValue
        keyText="Build Date"
        valueText={security.buildDate && format(security.buildDate, DateFormat.MONTH_YEAR)}
      />
      <KeyValue
        keyText="Compliance Date"
        valueText={security.complianceDate && format(security.complianceDate, DateFormat.MONTH_YEAR)}
      />
      <KeyValue keyText="Colour" valueText={security.colour} />

      {itemDoesNotExist([NodifiEnumKindsPurchase.TrailerTruck], security.kind?.id) && (
        <KeyValue keyText="Transmission" valueText={security.transmission} />
      )}

      <KeyValue keyText="Odometer" valueText={formatNumber({ value: security.odometer, unit: 'kilometer' })} />
      <KeyValue keyText="Fuel Type" valueText={security.fuelType} />
    </LayoutGrid>
  );
});
