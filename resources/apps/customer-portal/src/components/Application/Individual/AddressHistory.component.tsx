import { ValidatedKeyValue } from '@/components/common/ValidKeyValue.component';
import Add from '@mui/icons-material/Add';
import { Button, Stack, Typography } from '@mui/material';
import { NodifiEnumValuesOccupancySituation } from '@nodifi/types';
import { DateFormat, LayoutGrid, StyledListItem } from '@nodifi/ui';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';

export interface AddressHistoryProps {
  addressHistory?: App.ApplicationForms.People.Data.Responses.PersonOccupancyHistoryData;
  onAddAddress?: () => void;
  onEdit?: (id: string | null) => void;
}

export const AddressHistory = ({ addressHistory, onAddAddress, onEdit }: AddressHistoryProps) => {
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
    <LayoutGrid breakPoints={{ xs: 12, md: 6 }} rowSpacing={2} columnSpacing={3}>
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
        <ValidatedKeyValue
          keyText={'Total History'}
          valueText={addressHistory?.totalOccupancyTime}
          isValid={addressHistory?.hasSufficientHistory ?? false}
        />

        <Button startIcon={<Add />} onClick={onAddAddress} variant={'contained'}>
          Address
        </Button>
      </Stack>

      <Stack spacing={0.5}>
        <Typography variant={'body2'}>Current Address</Typography>

        {hasCurrentAddress ? (
          currentAddress?.map((address, index) => (
            <StyledListItem
              key={address.id}
              title={`${address.address?.addressLine1}, ${address.address?.suburb}, ${address.address?.state} ${address.address?.postcode}`}
              titleVariant={'body1'}
              subtitle={getDateText(address.endDate, address.startDate, true)}
              onClick={() => onEdit?.(address.id)}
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
            <StyledListItem
              key={address.id}
              title={`${address.address?.addressLine1}, ${address.address?.suburb}, ${address.address?.state} ${address.address?.postcode}`}
              titleVariant={'body1'}
              subtitle={getDateText(address.endDate, address.startDate)}
              onClick={() => onEdit?.(address.id)}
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
