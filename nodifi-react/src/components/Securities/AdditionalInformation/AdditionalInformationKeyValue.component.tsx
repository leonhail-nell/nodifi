import {
  AgriculturalMachineryInformation,
  HeavyVehicleInformation,
  LeisureGoodsInformation,
  MotorVehicleInformation,
  OtherEquipmentInformation,
  YellowGoodsInformation,
} from '@/components';
import { NodifiEnumKindsPurchase } from '@/types/enums';
import { Box, Stack, Typography } from '@mui/material';
import { ReactElement, memo } from 'react';

export const AdditionalInformationKeyValue = memo((props: { security: App.Data.Applications.PurchaseData }) => {
  const { security } = props;

  const InformationComponents = new Map<string, ReactElement>([
    [NodifiEnumKindsPurchase.MotorVehicle, <MotorVehicleInformation security={security} />],
    [NodifiEnumKindsPurchase.HeavyVehicles, <HeavyVehicleInformation security={security} />],
    [NodifiEnumKindsPurchase.YellowGoods, <YellowGoodsInformation security={security} />],
    [NodifiEnumKindsPurchase.AgriculturalMachinery, <AgriculturalMachineryInformation security={security} />],
    [NodifiEnumKindsPurchase.OtherEquipment, <OtherEquipmentInformation security={security} />],
    [NodifiEnumKindsPurchase.LeisureGoods, <LeisureGoodsInformation security={security} />],
  ]);

  return (
    InformationComponents.get(security.parentKindId) && (
      <Stack direction={'column'}>
        <Box mb={1}>
          <Typography variant="body2">Additional Information</Typography>
        </Box>
        {InformationComponents.get(security.parentKindId) || null}
      </Stack>
    )
  );
});
