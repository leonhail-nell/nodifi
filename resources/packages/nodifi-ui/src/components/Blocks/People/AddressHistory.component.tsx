import Add from '@mui/icons-material/Add';
import Delete from '@mui/icons-material/Delete';
import Edit from '@mui/icons-material/Edit';
import { Stack, Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { NodifiEnumValuesOccupancySituation } from '@nodifi/types';
import { format } from 'date-fns';
import { useCallback, useMemo } from 'react';
import { DateFormat } from '../../../constants';
import { ActionsMenu } from '../../common/ActionsMenu.component';
import { SplitButton } from '../../common/SplitButton.component';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

export interface AddressHistoryProps {
  addresses?: App.ApplicationForms.People.Data.Responses.OccupancyData[];
  onAddAddress?: () => void;
  onCopyExistingAddress?: () => void;
  onCopyApplicantAddressHistory?: () => void;
  onDelete?: (occupancy?: string) => void;
  onEdit?: (id: string | null) => void;
}

export const AddressHistory = ({
  addresses,
  onAddAddress,
  onCopyExistingAddress,
  onCopyApplicantAddressHistory,
  onEdit,
  onDelete,
}: AddressHistoryProps) => {
  const getDateText = useCallback((to?: string | null, from?: string | null, isCurrent: boolean = false) => {
    const formattedFrom = from ? format(from, DateFormat.DAY_MONTH_YEAR) : 'DD/MM/YYYY';
    const formattedTo = to ? format(to, DateFormat.DAY_MONTH_YEAR) : 'DD/MM/YYYY';

    if (isCurrent) {
      return from ? `${formattedFrom} - Current` : 'Current';
    }

    return `${formattedFrom} - ${formattedTo}`;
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
        <Table id="addressHistoryTable" data-testid={'address-history-table'}>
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
                  <TableCell>
                    {getDateText(row.endDate, row.startDate, row.type === NodifiEnumValuesOccupancySituation.Current)}
                  </TableCell>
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
