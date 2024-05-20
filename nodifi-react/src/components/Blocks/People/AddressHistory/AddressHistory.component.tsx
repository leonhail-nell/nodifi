import { ActionsMenu, SplitButton, StyledTableRow } from '@/components';
import { DateFormat } from '@/constants';
import { Add, Delete, Edit } from '@mui/icons-material';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { AddressHistoryProps } from './AddressHistory.types';

export const AddressHistory = ({
  addresses,
  onAddAddress,
  onCopyExistingAddress,
  onCopyApplicantAddressHistory,
  onEdit,
  onDelete,
}: AddressHistoryProps) => {
  const getDateText = useCallback((to?: string | null, from?: string | null) => {
    const formattedTo = to ? format(to, DateFormat.DAY_MONTH_YEAR) : null;
    const formattedFrom = from ? format(from, DateFormat.DAY_MONTH_YEAR) : null;

    if (to && from) {
      return `${formattedFrom} - ${formattedTo}`;
    } else if (from) {
      return `${formattedFrom} - Current`;
    } else {
      return 'Current';
    }
  }, []);

  const referenceActions = useCallback(
    (row: App.ApplicationForms.People.Data.Responses.OccupancyData) => [
      {
        icon: Edit,
        title: 'Edit',
        onClick: () => onEdit?.(row.id),
      },
      {
        icon: Delete,
        title: 'Delete',
        onClick: () => onDelete?.(row.id ?? undefined),
      },
    ],
    [onEdit, onDelete]
  );

  const addressSubActions = useMemo(
    () => [
      {
        title: 'Copy Existing Address',
        onClick: onCopyExistingAddress,
      },
      {
        title: 'Copy Person Address History',
        onClick: onCopyApplicantAddressHistory,
        disabled: !addresses || addresses.length > 0,
      },
    ],
    [onCopyExistingAddress, onCopyApplicantAddressHistory, addresses]
  );

  return (
    <Stack spacing={2}>
      <Stack direction={'row'} justifyContent={'space-between'}>
        <Stack spacing={0.5}>
          <Typography variant="h3">Address History</Typography>

          <Typography>
            Please provide 3 years of history for the individuals primary place of residence along with their current
            postal address.
          </Typography>
        </Stack>

        <SplitButton
          buttonText="Address"
          buttonProps={{
            startIcon: <Add />,
            onClick: () => onAddAddress?.(),
          }}
          actions={addressSubActions}
          sx={{ alignSelf: 'start' }}
        />
      </Stack>

      <TableContainer>
        <Table id="addressHistoryTable">
          <TableHead>
            <TableRow>
              <TableCell>Type</TableCell>
              <TableCell>Address</TableCell>
              <TableCell>Dates</TableCell>
              <TableCell></TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {addresses && addresses.length > 0 ? (
              addresses?.map((row) => (
                <StyledTableRow onClick={() => onEdit?.(row.id)} key={row.id}>
                  <TableCell>{row.type}</TableCell>
                  <TableCell>{row.address?.fullAddress}</TableCell>
                  <TableCell>{getDateText(row.startDate, row.endDate)}</TableCell>
                  <TableCell size={'small'} width={60}>
                    <ActionsMenu actions={referenceActions(row)} />
                  </TableCell>
                </StyledTableRow>
              ))
            ) : (
              <StyledTableRow noCursor noHover>
                <TableCell colSpan={6}>No address history found.</TableCell>
              </StyledTableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
