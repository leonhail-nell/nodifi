import CakeOutlined from '@mui/icons-material/CakeOutlined';
import CampaignOutlined from '@mui/icons-material/CampaignOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import { Stack, Typography } from '@mui/material';
import { KeyValue } from '../../components';
import { IconTile } from '../common/IconTile.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';

export const NewCrmPersonalDetails = () => {
  const personalDetails = {
    address: '151 Pirie Street Adelaide, South Australia 5000',
    birthday: '23rd March 1980 (45y)',
    originalLeadSource: 'Asset Finance Exchange',
    licenceNumber: 'c123456',
    expiryDate: '01/01/2027',
    cardNumber: '1',
    issuingState: 'South Australia',
    comprehensive: 800,
    oneScore: 800,
    negativeData: 800,
    onePointOneScore: 800,
  };

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Personal Details</Typography>
      <LayoutGrid breakPoints={{ xs: 12, sm: 4 }}>
        <Stack spacing={1} direction={'row'} alignItems={'center'}>
          <IconTile
            icon={PlaceOutlined}
            bgColour={'grey.200'}
            iconColour={'primary'}
            width={'32px'}
            height={'32px'}
            iconSize="small"
          />
          <KeyValue keyText={'Address'} valueText={personalDetails.address ?? '-'} />
        </Stack>
        <Stack spacing={1} direction={'row'} alignItems={'center'}>
          <IconTile
            icon={CakeOutlined}
            bgColour={'grey.200'}
            iconColour={'primary'}
            width={'32px'}
            height={'32px'}
            iconSize="small"
          />
          <KeyValue keyText={'Birthday'} valueText={personalDetails.birthday ?? '-'} />
        </Stack>
        <Stack spacing={1} direction={'row'} alignItems={'center'}>
          <IconTile
            icon={CampaignOutlined}
            bgColour={'grey.200'}
            iconColour={'primary'}
            width={'32px'}
            height={'32px'}
            iconSize="small"
          />
          <KeyValue keyText={'Original Lead Source'} valueText={personalDetails.originalLeadSource ?? '-'} />
        </Stack>
      </LayoutGrid>
      <LayoutGrid breakPoints={{ xs: 12, sm: 3, md: 2 }} sx={{ opacity: 0.6 }}>
        <LayoutGridItem breakPoints={{ sm: 12 }}>
          <Typography variant={'body2'}>Drivers Licence</Typography>
        </LayoutGridItem>
        <KeyValue keyText={'Licence Number'} valueText={personalDetails.licenceNumber ?? '-'} />
        <KeyValue keyText={'Expiry Date'} valueText={personalDetails.expiryDate ?? '-'} />
        <KeyValue keyText={'Card Number'} valueText={personalDetails.cardNumber ?? '-'} />
        <KeyValue keyText={'Issuing State'} valueText={personalDetails.issuingState ?? '-'} />
      </LayoutGrid>
      <LayoutGrid breakPoints={{ xs: 12, sm: 3, md: 2 }} sx={{ opacity: 0.6 }}>
        <LayoutGridItem breakPoints={{ sm: 12 }}>
          <Typography variant={'body2'}>Credit Score</Typography>
        </LayoutGridItem>
        <KeyValue keyText={'Comprehensive'} valueText={personalDetails.comprehensive ?? '-'} />
        <KeyValue keyText={'One Score'} valueText={personalDetails.oneScore ?? '-'} />
        <KeyValue keyText={'Negative Data'} valueText={personalDetails.negativeData ?? '-'} />
        <KeyValue keyText={'1.1 Score'} valueText={personalDetails.onePointOneScore ?? '-'} />
      </LayoutGrid>
    </Stack>
  );
};
