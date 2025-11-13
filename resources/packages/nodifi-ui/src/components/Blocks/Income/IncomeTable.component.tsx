import { Table, TableBody, TableCell, TableContainer, TableHead, Typography } from '@mui/material';
import { NodifiEnumValuesIncomeSituation, TypeOfNodifiEnumValuesIncomeSituation } from '@nodifi/types';
import { ComponentPropsWithoutRef } from 'react';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';
import { IncomeTableRow } from './IncomeTableRow.component';

interface IncomeTableProps extends Omit<ComponentPropsWithoutRef<typeof TableContainer>, 'onClick'> {
  data?: App.ApplicationForms.Incomes.Data.Responses.IncomeData[];
  situation?: TypeOfNodifiEnumValuesIncomeSituation;
  onClick?: (row: App.ApplicationForms.Incomes.Data.Responses.IncomeData) => void;
}

export const IncomeTable = ({ onClick, situation, data = [], ...rest }: IncomeTableProps) => {
  return (
    <TableContainer {...rest}>
      <Table>
        <TableHead>
          <StyledTableRow noCursor>
            <TableCell width={200}>Income Type</TableCell>
            <TableCell></TableCell>
            <TableCell>Start Date</TableCell>
            {situation === NodifiEnumValuesIncomeSituation.Previous && <TableCell>End Date</TableCell>}
            <TableCell>Time</TableCell>
            {situation !== NodifiEnumValuesIncomeSituation.Previous && (
              <TableCell align={'right'}>Net Monthly</TableCell>
            )}
            <TableCell width={60}></TableCell>
          </StyledTableRow>
        </TableHead>
        <TableBody>
          {data.length ? (
            data.map((row, index) => (
              <IncomeTableRow
                key={row.id}
                row={row}
                situation={situation}
                noBorderBottom={data.length - 1 === index}
                onClick={onClick}
              />
            ))
          ) : (
            <StyledTableRow noHover noCursor noBorderBottom>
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
