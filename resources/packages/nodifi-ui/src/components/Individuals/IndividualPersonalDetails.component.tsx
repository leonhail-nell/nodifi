import CakeOutlined from '@mui/icons-material/CakeOutlined';
import PlaceOutlined from '@mui/icons-material/PlaceOutlined';
import { Stack, Typography } from '@mui/material';
import { differenceInYears, format, parseISO } from 'date-fns';
import { useMemo } from 'react';
import { KeyValue } from '..';
import { IconTile } from '../common/IconTile.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';

export const IndividualPersonalDetails = ({
  address,
  dateOfBirth,
}: Pick<App.Crm.Individuals.Data.Responses.HomeData, 'address' | 'dateOfBirth'>) => {
  const formattedDateOfBirth = useMemo(() => {
    if (!dateOfBirth) return null;
    return `${format(parseISO(dateOfBirth), 'do MMMM yyyy')} (${differenceInYears(new Date(), parseISO(dateOfBirth))}y)`;
  }, [dateOfBirth]);
  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Personal Details</Typography>
      <LayoutGrid breakPoints={{ xs: 12, sm: 6 }}>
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
      </LayoutGrid>
    </Stack>
  );
};
