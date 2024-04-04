import {
  CalculatorTableContainer,
  ProfitCalculationsProps,
  PropertyDevelopmentFundingWorksheetSchemaType,
} from '@/components';
import { formatCurrency } from '@/utils';
import { Box, Stack, Table, TableBody, TableCell, TableRow, Typography } from '@mui/material';
import { useFormContext } from 'react-hook-form';

export const ProfitCalculationSummary = ({ profitCalculations }: ProfitCalculationsProps) => {
  const { watch } = useFormContext<PropertyDevelopmentFundingWorksheetSchemaType>();

  const DEFAULT_VALUE = 0;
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
                <TableCell align={'right'}>
                  {formatCurrency(profitCalculations?.grossRealisableValue?.value ?? DEFAULT_VALUE, 0)}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Selling Costs</TableCell>
                <TableCell align={'right'}>
                  ({formatCurrency(profitCalculations?.sellingCosts?.value ?? DEFAULT_VALUE, 0)})
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>GST</TableCell>
                <TableCell align={'right'}>({formatCurrency(gstTotal, 0)})</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>
                  <Typography variant={'body2'}>Nett Realisation Amount</Typography>
                </TableCell>
                <TableCell align={'right'}>
                  <Typography variant={'body2'}>
                    {formatCurrency(profitCalculations?.nettRealisationAmount?.value, 0)}
                  </Typography>
                </TableCell>
              </TableRow>
            </TableBody>
            <Box sx={{ height: 24 }} />
            <Typography variant={'h6'}>Profit</Typography>
            <TableBody>
              <TableRow>
                <TableCell>Return on TDC</TableCell>
                <TableCell align={'right'}>{formatCurrency(profitCalculations?.returnOnTDC?.value, 0)}</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Return on Equity</TableCell>
                <TableCell align={'right'}>{formatCurrency(profitCalculations?.returnOnEquity?.value, 0)}</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Project Profit</TableCell>
                <TableCell align={'right'}>{formatCurrency(profitCalculations?.projectProfit?.value, 0)}</TableCell>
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
                  {formatCurrency(profitCalculations?.totalDevelopmentCostsExcluding?.value, 0)}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Total Debt</TableCell>
                <TableCell align={'right'}>{formatCurrency(profitCalculations?.totalDebt?.value, 0)}</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Breakeven Sale Price</TableCell>
                <TableCell align={'right'}>
                  {formatCurrency(profitCalculations?.breakevenSalePrice?.value, 0)}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Total Pre-Sales</TableCell>
                <TableCell align={'right'}>{formatCurrency(totalPresales, 0)}</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Debt Cover</TableCell>
                <TableCell align={'right'}>{profitCalculations?.debtCover?.value}%</TableCell>
              </TableRow>
              <TableRow>
                <TableCell>
                  <Typography variant={'body2'}>Loan to Development Cost Ratio</Typography>
                </TableCell>
                <TableCell align={'right'}>
                  <Typography variant={'body2'}>{profitCalculations?.loanToDevelopmentCostRatio?.value}%</Typography>
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>
                  <Typography variant={'body2'}>LVR % "Stand Alone"</Typography>
                </TableCell>
                <TableCell align={'right'}>
                  <Typography variant={'body2'}>{profitCalculations?.lvr?.value}%</Typography>
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </CalculatorTableContainer>
      </Stack>
    </>
  );
};
