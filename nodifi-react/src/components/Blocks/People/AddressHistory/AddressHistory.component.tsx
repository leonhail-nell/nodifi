import { ActionsMenu, SplitButton } from '@/components';
import { Add, Delete, Edit } from '@mui/icons-material';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { useCallback, useMemo } from 'react';
import { AddressData, AddressHistoryProps } from './AddressHistory.types';

export const AddressHistory = ({
  addresses,
  onAddAddress,
  onCopyExistingAddress,
  onCopyApplicantAddressHistory,
  onEdit,
  onDelete,
}: AddressHistoryProps) => {
  // TODO: Update this logic when we understand backend data more
  const getDateText = useCallback((to?: string | null, from?: string | null) => {
    if (to && from) {
      return `${from} - ${to}`;
    } else if (from) {
      return `${from} - Current`;
    } else {
      return 'Current';
    }
  }, []);

  const referenceActions = useCallback(
    (row: AddressData) => [
      {
        icon: Edit,
        title: 'Edit',
        onClick: () => onEdit?.(row.id),
      },
      {
        icon: Delete,
        title: 'Delete',
        onClick: () => onDelete?.(row.id),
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
        title: 'Copy Applicant Address History',
        onClick: onCopyApplicantAddressHistory,
      },
    ],
    [onCopyExistingAddress, onCopyApplicantAddressHistory]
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
        <Table id="expenses-table">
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
                <TableRow onClick={() => onEdit?.(row.id)} key={row.id}>
                  <TableCell>{row.type}</TableCell>
                  <TableCell>{row.address}</TableCell>
                  <TableCell>{getDateText(row.to, row.from)}</TableCell>
                  <TableCell size={'small'} width={60}>
                    <ActionsMenu actions={referenceActions(row)} />
                  </TableCell>
                </TableRow>
              ))
            ) : (
              <TableRow>
                <TableCell colSpan={6}>No address history found.</TableCell>
              </TableRow>
            )}
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
