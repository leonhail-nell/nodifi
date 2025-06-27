import { Box, Table, TableBody, TableCell, TableContainer, Typography } from '@mui/material';
import { StyledTableRow } from '../../Tables/StyledTableRow.component';

interface IllionInsightsTableProps {
  insight: App.BankStatements.Data.Responses.InsightsData;
}

export const IllionInsightsTable = ({ insight }: IllionInsightsTableProps) => {
  return (
    <TableContainer>
      <Table>
        <TableBody>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }} colSpan={2}>
              <Typography variant={'body2'}>Income</Typography>
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Wages</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.wagesMonthly.currency}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Centrelink</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.centrelinkMonthly.currency}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Centrelink (Irregular Payments)</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.centrelinkIrregularPaymentsMonthly.currency}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Rent</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.rentCreditsSimpleAverage.currency}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }} colSpan={2}>
              <Typography variant={'body2'}>Accommodation Expenses</Typography>
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Rent</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.rentDebitsExcludingStrata.currency}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }} colSpan={2}>
              <Typography variant={'body2'}>General Insights and Liabilities</Typography>
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Dishonours</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.dishonoursMonthly.currency}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Overdrawn</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.overdrawnMonthly.currency}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Days in Negative</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.daysInNegative}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3, verticalAlign: 'top' }}>SACC Loans - Count by 30 Day Periods</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.saccLoansCountBy30DayPeriods.map((period, index) => (
                <Box key={index}>
                  {period.key}: {period.value}
                </Box>
              ))}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Number of Non-SACC Loans</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.numberOfNonSACCLoans}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Number of BNPL Providers</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.numberOfBNPLProviders}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Monthly Gambling Expenditure</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight?.gamblingExpenditureMonthly.currency ?? '0%'}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Number of Dishonours</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.numberOfDishonours}
            </TableCell>
          </StyledTableRow>
          <StyledTableRow noCursor noHover>
            <TableCell sx={{ pl: 3 }}>Credit Card Repayments</TableCell>
            <TableCell sx={{ pr: 3 }} align={'right'}>
              {insight.creditCardRepaymentsMonthly.currency}
            </TableCell>
          </StyledTableRow>
        </TableBody>
      </Table>
    </TableContainer>
  );
};
