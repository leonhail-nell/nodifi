import { Stack, Table, TableBody, TableCell, TableHead, TableRow, Typography, styled } from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { ReactNode } from 'react';
import { useFormContext } from 'react-hook-form';
import { PropertyDevelopmentFundingWorksheetSchemaType } from '../../schemas';
import { CalculatorTableContainer } from '../common/CalculatorTableContainer.component';

interface ProfitCalculationSummaryProps {
  grossRealisableValue?: App.Data.MoneyData;
  profitCalculations?: App.Calculators.PropertyDevelopmentFundingWorksheets.Data.ProfitCalculations;
}

export const StyledHeadingRow = styled(TableRow)({
  '&.MuiTableRow-root': { backgroundColor: 'transparent' },
  '& > .MuiTableCell-root': {
    backgroundColor: 'transparent',
    borderBottom: 'none',
    padding: 0,
  },
});

export const TableHeader = ({ children }: { children: ReactNode }) => (
  <TableHead>
    <StyledHeadingRow>
      <TableCell colSpan={2}>{children}</TableCell>
    </StyledHeadingRow>
  </TableHead>
);

export const ProfitCalculationSummary = ({
  grossRealisableValue,
  profitCalculations,
}: ProfitCalculationSummaryProps) => {
  const { watch } = useFormContext<{ input: PropertyDevelopmentFundingWorksheetSchemaType }>();

  const DEFAULT_PERCENTAGE_VALUE = 0;
  const [gstTotal, totalPresales] = watch(['input.developmentCosts.gst.totalCost', 'input.totalPresales']);

  return (
    <>
      <Typography variant={'h3'}>Profit Calculations</Typography>

      <Stack direction={'row'} spacing={2}>
        <CalculatorTableContainer sx={{ width: '100%' }}>
          <Table sx={{ marginBottom: 2.6 }}>
            <TableHeader>
              <Typography variant={'h6'}>Overview</Typography>
            </TableHeader>
            <TableBody>
              <TableRow>
                <TableCell>Gross Realisable Value</TableCell>
                <TableCell align={'right'}>{grossRealisableValue?.currency ?? formatCurrency(0, 0)}</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Selling Costs</TableCell>
                <TableCell align={'right'}>
                  ({profitCalculations?.sellingCosts?.currency ?? formatCurrency(0, 0)})
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>GST</TableCell>
                <TableCell align={'right'}>({formatCurrency(gstTotal, 0)})</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>
                  <Typography variant={'body2'}>Net Realisation Amount</Typography>
                </TableCell>
                <TableCell align={'right'}>
                  <Typography variant={'body2'}>
                    {profitCalculations?.netRealisationAmount?.currency ?? formatCurrency(0, 0)}
                  </Typography>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
          <Table>
            <TableHeader>
              <Typography variant={'h6'}>Profit</Typography>
            </TableHeader>
            <TableBody>
              <TableRow>
                <TableCell>Return on TDC</TableCell>
                <TableCell align={'right'}>{profitCalculations?.returnOnTDC ?? DEFAULT_PERCENTAGE_VALUE}%</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Return on Equity</TableCell>
                <TableCell align={'right'}>{profitCalculations?.returnOnEquity ?? DEFAULT_PERCENTAGE_VALUE}%</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Project Profit</TableCell>
                <TableCell align={'right'}>
                  {profitCalculations?.projectProfit?.currency ?? formatCurrency(0, 0)}
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </CalculatorTableContainer>

        <CalculatorTableContainer sx={{ width: '100%' }}>
          <Table>
            <TableHeader>
              <Typography variant={'h6'}>Project Analysis</Typography>
            </TableHeader>
            <TableBody>
              <TableRow>
                <TableCell>Total Development Costs (exGST)</TableCell>
                <TableCell align={'right'}>
                  {profitCalculations?.totalDevelopmentCostsExcluding?.currency ?? formatCurrency(0, 0)}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Total Debt</TableCell>
                <TableCell align={'right'}>{profitCalculations?.totalDebt?.currency ?? formatCurrency(0, 0)}</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Breakeven Sale Price</TableCell>
                <TableCell align={'right'}>
                  {profitCalculations?.breakevenSalePrice?.currency ?? formatCurrency(0, 0)}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Total Pre-Sales</TableCell>
                <TableCell align={'right'}>{formatCurrency(totalPresales, 0)}</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Debt Cover</TableCell>
                <TableCell align={'right'}>{profitCalculations?.debtCover ?? DEFAULT_PERCENTAGE_VALUE}%</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>
                  <Typography variant={'body2'}>Loan to Development Cost Ratio</Typography>
                </TableCell>
                <TableCell align={'right'}>
                  <Typography variant={'body2'}>
                    {profitCalculations?.loanToDevelopmentCostRatio ?? DEFAULT_PERCENTAGE_VALUE}%
                  </Typography>
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>
                  <Typography variant={'body2'}>LVR % "Stand Alone"</Typography>
                </TableCell>
                <TableCell align={'right'}>
                  <Typography variant={'body2'}>{profitCalculations?.lvr ?? DEFAULT_PERCENTAGE_VALUE}%</Typography>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </CalculatorTableContainer>
      </Stack>
    </>
  );
};
