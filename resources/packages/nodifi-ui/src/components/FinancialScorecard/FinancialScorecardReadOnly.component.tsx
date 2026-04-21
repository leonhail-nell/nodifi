import { Box, Table, TableBody, TableCell, TableHead, TableRow, Typography } from '@mui/material';
import { DEFAULT_COLUMN_WIDTH } from '../../constants';
import { StyledTableRow } from '../Tables/StyledTableRow.component';

interface FinancialScorecardReadOnlyProps {
  scorecardData?: App.Calculators.FinancialScorecards.Data.Scorecard;
  hideHeader?: boolean;
  hideDataType?: boolean;
  hideNumberOfMonths?: boolean;
}

export const FinancialScorecardReadOnly = ({
  scorecardData,
  hideHeader = false,
  hideDataType = false,
  hideNumberOfMonths = false,
}: FinancialScorecardReadOnlyProps) => {
  const periods = scorecardData?.periods.toSorted((a, b) => b.year.localeCompare(a.year)) ?? [];

  return (
    <Table
      data-testid="financial-scorecard-table"
      stickyHeader
      sx={{ '& .MuiTableRow-root': { cursor: 'auto', '&:hover': { background: 'transparent' } } }}
    >
      {!hideHeader && (
        <TableHead>
          <TableRow>
            <TableCell width={500}></TableCell>
            {!!periods.length &&
              periods.map((period, index) => (
                <TableCell key={`period-${index}`} width={DEFAULT_COLUMN_WIDTH} align={'right'}>
                  {period.year}
                </TableCell>
              ))}
          </TableRow>
        </TableHead>
      )}

      <TableBody>
        {!hideDataType && (
          <TableRow>
            <TableCell>Data Type</TableCell>
            {periods.map((p, index) => (
              <TableCell key={`data-type-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <Typography align="right">{p.dataType}</Typography>
              </TableCell>
            ))}
          </TableRow>
        )}

        {!hideNumberOfMonths && (
          <TableRow>
            <TableCell>Number of Months</TableCell>
            {periods.map((period, index) => (
              <TableCell key={`number-of-months-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <Typography align="right">{period.numberOfMonths}</Typography>
              </TableCell>
            ))}
          </TableRow>
        )}

        <TableRow>
          <TableCell colSpan={periods?.length + 1}>
            <Typography variant="body2" paddingTop={3}>
              Profit and Loss
            </Typography>
          </TableCell>
        </TableRow>

        <TableRow>
          <TableCell>Operating Revenue</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`operating-revenue-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.operatingRevenue.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Cost of Goods Sold</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`cost-of-goods-sold-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.costOfGoodsSold.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Gross Profit (Margin)</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`gross-profit-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">
                {period.grossProfit.currency} ({period.grossMargin}%)
              </Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow sx={{ '& > .MuiTableCell-root': { borderBottom: 'none' } }}>
          <TableCell>
            <Typography variant="body2">Net Profit Before Tax</Typography>
          </TableCell>
          {periods.map((period) => (
            <TableCell key={period.year}>
              <Typography align="right">{period.netProfitBeforeTax.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell colSpan={periods?.length + 1}>
            <Typography variant="body2" paddingTop={3}>
              Normalisation Adjustments
            </Typography>
          </TableCell>
        </TableRow>

        <TableRow>
          <TableCell>Tax Paid</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`tax-paid-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.taxPaid.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Net Profit After Tax</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`net-profit-after-tax-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.netProfitAfterTax.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Interest Paid</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`interest-paid-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.interestPaid.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Depreciation</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`depreciation-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.depreciationAmount.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Amortisation</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`amortisation-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.amortisationAmount?.currency || '$0'}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Total Income/(Expense) Adjustments*</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`total-income-expense-adjustments-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.totalIncomeExpenseAdjustments?.currency ?? '$0'}</Typography>
            </TableCell>
          ))}
        </TableRow>

        {scorecardData?.collectedIncomeExpenseAdjustments?.map((collectedIncomeAdjustment, index) => (
          <TableRow
            key={`adjustment-row-${index}`}
            sx={(theme) => ({
              backgroundColor: theme.palette.grey[50],
              '&:hover': {
                background: `${theme.palette.grey[50]} !important`,
              },
              cursor: 'auto',
            })}
          >
            <TableCell align={'left'}>
              <Box paddingLeft={3}>{collectedIncomeAdjustment.description}</Box>
            </TableCell>
            {periods.map((period) => (
              <TableCell key={period.year} width={DEFAULT_COLUMN_WIDTH} align={'right'}>
                {period.incomeExpenseAdjustments?.find((adjustment) => adjustment.id === collectedIncomeAdjustment.id)
                  ?.amount?.currency ?? '$0'}
              </TableCell>
            ))}
          </TableRow>
        ))}

        <TableRow>
          <TableCell>EBITDA</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`net-profit-after-tax-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.ebitda.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Owners' Salary Adjustments (+ / -)</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`owners-salary-adjustments-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.ownersSalaryAdjustments.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Dividends</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`dividends-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.dividends.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell colSpan={periods?.length + 1}>
            <Typography variant="body2" paddingTop={3}>
              Balance Sheet
            </Typography>
          </TableCell>
        </TableRow>

        <TableRow>
          <TableCell>Number of Months</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`number-of-months-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.numberOfMonths}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>
            <Typography variant="body2">Total Assets</Typography>
          </TableCell>
          {periods.map((period, index) => (
            <TableCell key={`total-assets-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.totalAssets.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Cash</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`cash-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.cash.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Accounts Receivable</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`accounts-receivable-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.accountsReceivable.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Accounts Receivable</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`accounts-receivable-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.accountsReceivable.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Inventory</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`inventory-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.inventory.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Fixed Assets</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`fixed-assets-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.fixedAssets.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Total Current Assets</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`total-current-assets-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.totalCurrentAssets.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>
            <Typography variant="body2">Total Liabilities</Typography>
          </TableCell>
          {periods.map((period, index) => (
            <TableCell key={`total-liabilities-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.totalLiabilities.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Accounts Payable</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`accounts-payable-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.accountsPayable.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow sx={{ '& > MuiTableCell-root': { borderBottom: 'none' } }}>
          <TableCell>Total Current Liabilities</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`total-current-liabilities-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.balanceSheet?.totalCurrentLiabilities.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell colSpan={periods?.length + 1}>
            <Typography variant="body2" paddingTop={3}>
              Lending (Included in Total Liabilities)
            </Typography>
          </TableCell>
        </TableRow>

        <TableRow>
          <TableCell>Loans - Current</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`loans-current-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.lending?.currentLoans.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <TableRow>
          <TableCell>Loans - Non Current</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`loans-current-non-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.lending?.nonCurrentLoans.currency}</Typography>
            </TableCell>
          ))}
        </TableRow>

        <StyledTableRow>
          <TableCell>Total Existing Lending</TableCell>
          {periods.map((period, index) => (
            <TableCell key={`total-existing-lending-${index}`} width={DEFAULT_COLUMN_WIDTH}>
              <Typography align="right">{period.lending?.totalExistingLending.currency}</Typography>
            </TableCell>
          ))}
        </StyledTableRow>
      </TableBody>
    </Table>
  );
};
