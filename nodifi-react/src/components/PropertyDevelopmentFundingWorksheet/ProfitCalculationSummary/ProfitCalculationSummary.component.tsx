import {
  CalculatorTableContainer,
  ProfitCalculationSummaryProps,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components';
import { formatCurrency } from '@/utils';
import { Box, Stack, Table, TableBody, TableCell, TableRow, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const ProfitCalculationSummary = ({
  grossRealisableValue,
  profitCalculations,
}: ProfitCalculationSummaryProps) => {
  const { watch } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  const DEFAULT_PERCENTAGE_VALUE = 0;
  const [gstTotal, totalPresales] = watch(['developmentCosts.gst.totalCost', 'totalPresales']);

  return (
    <>
      <Typography variant={'h3'}>Profit Calculations</Typography>

      <Stack direction={'row'} spacing={2}>
        <CalculatorTableContainer sx={{ width: '100%' }}>
          <Table>
            <Typography variant={'h6'}>Overview</Typography>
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
            <Box sx={{ height: 24 }} />
            <Typography variant={'h6'}>Profit</Typography>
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
            <Typography variant={'h6'}>Project Analysis</Typography>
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
