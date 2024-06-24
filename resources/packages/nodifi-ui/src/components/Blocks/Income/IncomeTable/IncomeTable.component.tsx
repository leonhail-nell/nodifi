import { IncomeTableRow, IncomeTableRowData, StyledTableRow } from '@/components';
import { Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';

type IncomeTableProps = {
  data?: IncomeTableRowData[];
};

export const IncomeTable = ({ data = [] }: IncomeTableProps) => {
  return (
    <TableContainer>
      <Table>
        <TableHead>
          <TableRow>
            <TableCell>Income Type</TableCell>
            <TableCell></TableCell>
            <TableCell>Start Date</TableCell>
            <TableCell>End Date</TableCell>
            <TableCell>Time</TableCell>
            <TableCell align={'right'}>Net Monthly</TableCell>
            <TableCell width={60}></TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {data.length ? (
            data.map((row) => <IncomeTableRow key={row.id} row={row} />)
          ) : (
            <StyledTableRow noHover noCursor>
              <TableCell colSpan={7}>
                <Typography>No results found</Typography>
              </TableCell>
            </StyledTableRow>
          )}
        </TableBody>
      </Table>
    </TableContainer>
  );
};
