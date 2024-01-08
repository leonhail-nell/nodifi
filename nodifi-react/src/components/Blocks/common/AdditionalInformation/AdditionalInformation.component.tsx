import {
  AdditionalInformationSchemaType,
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

export type AdditionalInformation = {
  additionalInformation: AdditionalInformationSchemaType;
};

export const AdditionalInformation = (props: { security: App.Data.Applications.PurchaseData }) => {
  const { security } = props;

  const InformationForms = new Map<string, ReactElement>([
    [NodifiEnumKindsPurchase.AgriculturalMachinery, <AgriculturalMachinery />],
    [NodifiEnumKindsPurchase.MotorVehicle, <MotorVehicle />],
    [NodifiEnumKindsPurchase.HeavyVehicles, <HeavyVehicles kind={security.kind?.id} />],
    [NodifiEnumKindsPurchase.AgriculturalMachinery, <AgriculturalMachinery />],
    [NodifiEnumKindsPurchase.LeisureGoods, <LeisureGoods kind={security.kind?.id} />],
    [NodifiEnumKindsPurchase.OtherEquipment, <OtherEquipment />],
    [NodifiEnumKindsPurchase.YellowGoods, <YellowGoods />],
  ]);

  return (
    <Stack spacing={2}>
      <Typography variant="h3">Additional Information</Typography>

      {InformationForms.get(security.parentKindId) || null}
    </Stack>
  );
};
