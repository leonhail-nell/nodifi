import {
  Stack,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableFooter,
  TableHead,
  TableRow,
  Typography,
} from '@mui/material';
import { NodifiEnumValuesOccupancySituation } from '@nodifi/types';
import { format } from 'date-fns';
import { StyledTableRow } from '../Tables/StyledTableRow.component';

export interface AddressDetailsProps {
  addressHistory: App.Enablement.Data.Responses.AddressHistoryData;
}

export const AddressHistoryDetails = ({ addressHistory }: AddressDetailsProps) => {
  const { addresses, totalOccupancyTime } = addressHistory;

  const defaultEndDate = (address: App.Enablement.Data.Responses.AddressData) =>
    address.type === NodifiEnumValuesOccupancySituation.Current ? 'Current' : 'DD/MM/YYYY';

  return (
    <Stack spacing={2}>
      <Typography variant={'h4'}>Address History</Typography>

      <TableContainer>
        <Table id="addressHistoryDetails">
          <TableHead>
            <TableRow>
              <TableCell>Situation</TableCell>
              <TableCell>Address</TableCell>
              <TableCell width={100}>Start Date</TableCell>
              <TableCell width={140}>End Date</TableCell>
              <TableCell width={200}>Time</TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            {addresses.length > 0 ? (
              addresses?.map((address, index) => (
                <StyledTableRow key={index} noCursor noHover>
                  <TableCell>{address.situation}</TableCell>
                  <TableCell>{address.fullAddress}</TableCell>
                  <TableCell>{address.startDate ? format(address.startDate, 'dd/MM/yyyy') : ''}</TableCell>
                  <TableCell>
                    {address.endDate ? format(address.endDate, 'dd/MM/yyyy') : defaultEndDate(address)}
                  </TableCell>
                  <TableCell>{address.duration}</TableCell>
                </StyledTableRow>
              ))
            ) : (
              <StyledTableRow noCursor noHover>
                <TableCell colSpan={6}>No address history found.</TableCell>
              </StyledTableRow>
            )}
          </TableBody>
          <TableFooter>
            <TableRow>
              <TableCell colSpan={3} />
              <TableCell sx={{ textAlign: 'right' }}>Total: </TableCell>
              <TableCell>{totalOccupancyTime}</TableCell>
            </TableRow>
          </TableFooter>
        </Table>
      </TableContainer>
    </Stack>
  );
};
