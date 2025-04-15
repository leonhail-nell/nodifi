import { Stack, Typography } from '@mui/material';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { useMemo } from 'react';
import { AgriculturalMachinery } from './AgriculturalMachinery.component';
import { HeavyVehicles } from './HeavyVehicles.component';
import { LeisureGoods } from './LeisureGoods.component';
import { MotorVehicle } from './MotorVehicle.component';
import { OtherEquipment } from './OtherEquipment.component';
import { YellowGoods } from './YellowGoods.component';

interface AdditionalInformationProps {
  kindId?: string;
  parentKindId?: string;
}

export const AdditionalInformation = ({ kindId, parentKindId }: AdditionalInformationProps) => {
  const informationByParentKind = useMemo(() => {
    switch (parentKindId) {
      case NodifiEnumKindsPurchase.Purchase:
        return <MotorVehicle />;
      case NodifiEnumKindsPurchase.HeavyVehicles:
        return <HeavyVehicles kind={kindId} />;
      case '9-23':
        return <YellowGoods />;
      case '9-21':
        return <AgriculturalMachinery />;
      case NodifiEnumKindsPurchase.OtherEquipment:
        return <OtherEquipment />;
      case NodifiEnumKindsPurchase.LeisureGoods:
        return <LeisureGoods kind={kindId} />;
      default:
        return null;
    }
  }, [parentKindId, kindId]);

  return (
    <Stack spacing={2}>
      <Typography variant="h3">Additional Information</Typography>

      {informationByParentKind}
    </Stack>
  );
};
