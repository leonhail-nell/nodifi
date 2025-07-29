import Add from '@mui/icons-material/Add';
import Edit from '@mui/icons-material/Edit';
import { Button, IconButton, ListItem, ListItemText, Stack, Typography } from '@mui/material';
import { NodifiEnumValuesOccupancySituation } from '@nodifi/types';
import { format } from 'date-fns';
import { memo, useCallback, useMemo } from 'react';
import { KeyValue, LayoutGrid } from '../../../components';
import { DateFormat } from '../../../constants';

const AddressRow = memo(
  ({
    label,
    subtitle,
    onEdit,
    isLastRow,
  }: {
    label: string;
    subtitle: string;
    onEdit: () => void;
    isLastRow: boolean;
  }) => (
    <ListItem divider={!isLastRow} disablePadding>
      <ListItemText>
        <Typography>{label}</Typography>
        <Typography variant={'small'}>{subtitle}</Typography>
      </ListItemText>
      <IconButton size={'small'} onClick={onEdit}>
        <Edit fontSize={'small'} />
      </IconButton>
    </ListItem>
  )
);

export interface CustomerAddressHistoryProps {
  addressHistory?: App.ApplicationForms.People.Data.Responses.PersonOccupancyHistoryData;
  onAddAddress?: () => void;
  onEdit?: (id: string | null) => void;
}

export const CustomerAddressHistory = ({ addressHistory, onAddAddress, onEdit }: CustomerAddressHistoryProps) => {
  const addresses = useMemo(() => addressHistory?.addresses, [addressHistory]);

  const getDateText = useCallback((to?: string | null, from?: string | null, isCurrent: boolean = false) => {
    const formattedFrom = from ? format(from, DateFormat.DAY_MONTH_YEAR) : 'DD/MM/YYYY';
    const formattedTo = to ? format(to, DateFormat.DAY_MONTH_YEAR) : 'DD/MM/YYYY';

    if (isCurrent) {
      return from ? `${formattedFrom} - Current` : 'Current';
    }

    return `${formattedFrom} - ${formattedTo}`;
  }, []);

  const currentAddress = useMemo(
    () => addresses?.filter((address) => address.type === NodifiEnumValuesOccupancySituation.Current),
    [addresses]
  );

  const previousAddresses = useMemo(
    () => addresses?.filter((address) => address.type === NodifiEnumValuesOccupancySituation.Previous),
    [addresses]
  );

  const hasCurrentAddress = useMemo(() => currentAddress && currentAddress.length > 0, [currentAddress]);
  const hasPreviousAddress = useMemo(() => previousAddresses && previousAddresses.length > 0, [previousAddresses]);

  return (
    <LayoutGrid breakPoints={{ xs: 12, md: 6 }} spacing={2}>
      <Stack spacing={0.5}>
        <Typography variant={'h4'}>Address History</Typography>

        <Typography color={'textSecondary'}>
          Please provide{' '}
          <Typography variant={'body2'} color={'textSecondary'} component={'span'}>
            3 years of address history
          </Typography>{' '}
          for your primary place of residence.
        </Typography>
      </Stack>

      <Stack spacing={0.5} justifyContent={'space-between'} direction={'row'} alignItems={'start'}>
        <KeyValue keyText={'Total History'} valueText={addressHistory?.totalOccupancyTime} />

        <Button startIcon={<Add />} onClick={onAddAddress} variant={'contained'}>
          Address
        </Button>
      </Stack>

      <Stack spacing={0.5}>
        <Typography variant={'body2'}>Current Address</Typography>

        {hasCurrentAddress ? (
          currentAddress?.map((address, index) => (
            <AddressRow
              key={address.id}
              label={`${address.address?.addressLine1}, ${address.address?.suburb}, ${address.address?.state} ${address.address?.postcode}`}
              subtitle={getDateText(address.endDate, address.startDate, true)}
              onEdit={() => onEdit?.(address.id)}
              isLastRow={index === currentAddress?.length - 1}
            />
          ))
        ) : (
          <Typography color={'textSecondary'}>No current address provided.</Typography>
        )}
      </Stack>

      <Stack spacing={0.5}>
        <Typography variant={'body2'}>Previous Address</Typography>

        {hasPreviousAddress ? (
          previousAddresses?.map((address, index) => (
            <AddressRow
              key={address.id}
              label={`${address.address?.addressLine1}, ${address.address?.suburb}, ${address.address?.state} ${address.address?.postcode}`}
              subtitle={getDateText(address.endDate, address.startDate)}
              onEdit={() => onEdit?.(address.id)}
              isLastRow={index === previousAddresses.length - 1}
            />
          ))
        ) : (
          <Typography color={'textSecondary'}>No previous address provided.</Typography>
        )}
      </Stack>
    </LayoutGrid>
  );
};
