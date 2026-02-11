import CakeOutlined from '@mui/icons-material/CakeOutlined';
import CampaignOutlined from '@mui/icons-material/CampaignOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import { Stack, Typography } from '@mui/material';
import { TypeOfEnumsLeadsSource } from '@nodifi/types';
import { differenceInYears, format, parseISO } from 'date-fns';
import { useMemo } from 'react';
import { KeyValue } from '..';
import { IconTile } from '../common/IconTile.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const IndividualPersonalDetails = ({
  address,
  dateOfBirth,
  originalLeadSource,
}: {
  address?: string | null;
  dateOfBirth?: string | null;
  originalLeadSource?: TypeOfEnumsLeadsSource;
}) => {
  const formattedDateOfBirth = useMemo(() => {
    if (!dateOfBirth) return null;
    return `${format(parseISO(dateOfBirth), 'do MMMM yyyy')} (${differenceInYears(new Date(), parseISO(dateOfBirth))}y)`;
  }, [dateOfBirth]);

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
          <KeyValue keyText={'Address'} valueText={address ?? '-'} />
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
          <KeyValue keyText={'Birthday'} valueText={formattedDateOfBirth ?? '-'} />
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
          <KeyValue keyText={'Original Lead Source'} valueText={originalLeadSource ?? '-'} />
        </Stack>
      </LayoutGrid>
    </Stack>
  );
};
