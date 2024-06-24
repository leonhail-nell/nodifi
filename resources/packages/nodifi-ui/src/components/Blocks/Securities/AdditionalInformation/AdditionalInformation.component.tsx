import {
  AdditionalInformationProps,
  AgriculturalMachinery,
  HeavyVehicles,
  LeisureGoods,
  MotorVehicle,
  OtherEquipment,
  YellowGoods,
} from '@/components';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { Stack, Typography } from '@mui/material';
import { ReactElement } from 'react';

export const AdditionalInformation = ({ kindId, parentKindId }: AdditionalInformationProps) => {
  const InformationForms = new Map<string, ReactElement>([
    [NodifiEnumKindsPurchase.AgriculturalMachinery, <AgriculturalMachinery />],
    [NodifiEnumKindsPurchase.MotorVehicle, <MotorVehicle />],
    [NodifiEnumKindsPurchase.HeavyVehicles, <HeavyVehicles kind={kindId} />],
    [NodifiEnumKindsPurchase.AgriculturalMachinery, <AgriculturalMachinery />],
    [NodifiEnumKindsPurchase.LeisureGoods, <LeisureGoods kind={kindId} />],
    [NodifiEnumKindsPurchase.OtherEquipment, <OtherEquipment />],
    [NodifiEnumKindsPurchase.YellowGoods, <YellowGoods />],
  ]);

  return (
    <Stack spacing={2}>
      <Typography variant="h3">Additional Information</Typography>

      {InformationForms.get(parentKindId) || null}
    </Stack>
  );
};
