import { IncomeTableRow, StyledTableRow } from '@/components';
import { NodifiEnumValuesIncomeSituation, TypeOfNodifiEnumValuesIncomeSituation } from '@/types/enums';
import { Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';

type IncomeTableProps = {
  data?: App.ApplicationForms.Incomes.Data.Responses.IncomeData[];
  situation?: TypeOfNodifiEnumValuesIncomeSituation;
  onClick?: (id: string) => void;
};

export const IncomeTable = ({ onClick, situation, data = [] }: IncomeTableProps) => {
  return (
    <TableContainer>
      <Table>
        <TableHead>
          <TableRow>
            <TableCell>Income Type</TableCell>
            <TableCell></TableCell>
            <TableCell>Start Date</TableCell>
            {situation === NodifiEnumValuesIncomeSituation.Previous && <TableCell>End Date</TableCell>}
            <TableCell>Time</TableCell>
            {situation === NodifiEnumValuesIncomeSituation.Current && (
              <TableCell align={'right'}>Net Monthly</TableCell>
            )}
            <TableCell width={60}></TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {data.length ? (
            data.map((row) => <IncomeTableRow key={row.id} row={row} situation={situation} onClick={onClick} />)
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
