import { Box, Stack, Typography } from '@mui/material';
import { NodifiEnumKindsPurchase } from '@nodifi/types';
import { memo, useMemo } from 'react';
import { AgriculturalMachineryInformation } from './AgriculturalMachineryInformation.component';
import { HeavyVehicleInformation } from './HeavyVehicleInformation.component';
import { LeisureGoodsInformation } from './LeisureGoodsInformation.component';
import { MotorVehicleInformation } from './MotorVehicleInformation.component';
import { OtherEquipmentInformation } from './OtherEquipmentInformation.component';
import { YellowGoodsInformation } from './YellowGoodsInformation.component';

export const AdditionalInformationKeyValue = memo(
  (props: { security: App.Enablement.Data.Responses.SecurityIndexData }) => {
    const { security } = props;

    const informationByParentKind = useMemo(() => {
      switch (security.parentKindId) {
        case NodifiEnumKindsPurchase.Purchase:
          return <MotorVehicleInformation security={security} />;
        case NodifiEnumKindsPurchase.HeavyVehicles:
          return <HeavyVehicleInformation security={security} />;
        case '9-23':
          return <YellowGoodsInformation security={security} />;
        case '9-21':
          return <AgriculturalMachineryInformation security={security} />;
        case NodifiEnumKindsPurchase.OtherEquipment:
          return <OtherEquipmentInformation security={security} />;
        case NodifiEnumKindsPurchase.LeisureGoods:
          return <LeisureGoodsInformation security={security} />;
        default:
          return null;
      }
    }, [security]);

    return (
      <Stack direction={'column'}>
        <Box mb={1}>
          <Typography variant="body2">Additional Information</Typography>
        </Box>
        {informationByParentKind}
      </Stack>
    );
  }
);
