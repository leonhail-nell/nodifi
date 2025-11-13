import { Table, TableBody, TableCell, TableContainer, TableHead, TableRow, Typography } from '@mui/material';
import { t } from '@nodifi/i18n';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

type IncomeSummaryTableProps = {
  incomes?: App.ApplicationForms.Incomes.Data.Responses.IncomeData[];
};

export const IncomeSummaryTable = ({ incomes = [] }: IncomeSummaryTableProps) => {
  return (
    <TableContainer>
      <Table sx={{ '& tr:last-child td': { borderBottom: 'none' } }}>
        <TableHead>
          <TableRow>
            <TableCell width={200}>Income Situation</TableCell>
            <TableCell width={150}>Start Date</TableCell>
            <TableCell width={150}>End Date</TableCell>
            <TableCell>Income Type</TableCell>
          </TableRow>
        </TableHead>
        <TableBody>
          {incomes.length ? (
            incomes.map((income) => (
              <StyledTableRow
                noHover
                noCursor
                key={income.id}
                sx={(theme) => ({
                  backgroundColor: income.isMissingIncomePeriod ? theme.palette.lightBlue[50] : 'transparent',
                  ':hover': {
                    backgroundColor: income.isMissingIncomePeriod ? theme.palette.lightBlue[50] : 'transparent',
                  },
                })}
              >
                <TableCell>{income.situation && t(income.situation, { ns: 'incomeSituationTypes' })}</TableCell>
                <TableCell>{income.startDate || '-'}</TableCell>
                <TableCell>{income.endDate || '-'}</TableCell>
                <TableCell>
                  {income.isMissingIncomePeriod ? (
                    <Typography noWrap variant={'body2'}>
                      Missing employment history
                    </Typography>
                  ) : (
                    income.kind?.name
                  )}
                </TableCell>
              </StyledTableRow>
            ))
          ) : (
            <StyledTableRow noHover noCursor>
              <TableCell colSpan={4}>No income records found</TableCell>
            </StyledTableRow>
          )}
        </TableBody>
      </Table>
    </TableContainer>
  );
};
