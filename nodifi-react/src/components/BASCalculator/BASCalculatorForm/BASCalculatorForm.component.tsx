import { CurrencyField, FieldWrapper, type BASCalculatorFormSchemaType } from '@/components';
import { BASCalculatorQuarterOption } from '@/types';
import {
  Stack,
  Table,
  TableBody,
  TableCell,
  TableCellProps,
  TableContainer,
  TableHead,
  TableRow,
  TextField,
  Typography,
  styled,
} from '@mui/material';
import { grey } from '@mui/material/colors';
import { format } from 'date-fns';
import { useFieldArray, useFormContext } from 'react-hook-form';

const StyledTableCell = styled(TableCell)<TableCellProps>(({ theme }) => ({
  zIndex: 1,
  background: theme.palette.background.paper,
}));

const StickyTableCell = styled(StyledTableCell)<TableCellProps>(() => ({
  position: 'sticky',
  left: 0,
}));

export interface BASCalculatorFormProps {
  results?: App.Calculators.Data.Bas.BasCalculatorOutput;
  quarters: BASCalculatorQuarterOption[];
}

export const BASCalculatorForm = ({ results, quarters }: BASCalculatorFormProps) => {
  const { formState, register, control } = useFormContext<BASCalculatorFormSchemaType>();

  const { fields } = useFieldArray({
    name: 'fiscalQuarters',
    control,
  });

  return (
    <Stack mb={2}>
      <FieldWrapper
        fieldId="name"
        label="Name"
        error={!!formState.errors.name}
        errorMessage={formState.errors.name?.message}
        renderField={(error) => <TextField {...register('name')} error={error} />}
      />
      <FieldWrapper
        fieldId="description"
        label="Description"
        error={!!formState.errors.description}
        errorMessage={formState.errors.description?.message}
        renderField={(error) => <TextField {...register('description')} multiline rows={1} error={error} />}
      />
      <TableContainer sx={{ width: '100%', margin: 'auto' }}>
        <Table stickyHeader>
          <TableHead sx={{ backgroundColor: grey[100] }}>
            <TableRow>
              <StickyTableCell sx={{ zIndex: 10 }}>
                <Typography variant="body2">Item</Typography>
              </StickyTableCell>
              {quarters.map((quarter) => (
                <StyledTableCell key={`item-${quarter.endDate}`}>
                  <Typography variant="body2" align="right">
                    Quarter {quarter.quarter}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell width={140}>
                <Typography variant="body2" align="right">
                  Total
                </Typography>
              </StyledTableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            <TableRow>
              <StickyTableCell>
                <Typography>Period</Typography>
              </StickyTableCell>
              {quarters.map((quarter) => (
                <StyledTableCell key={`period-${quarter.endDate}`}>
                  <Typography align="right">
                    {format(quarter.startDate, 'MMM')} - {format(quarter.endDate, 'MMM')}{' '}
                    {format(quarter.startDate, 'yyyy')}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell></StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2">Item</Typography>
              </StickyTableCell>
              <StyledTableCell colSpan={5}></StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography>Total Sales Ex GST</Typography>
              </StickyTableCell>
              {fields.map((f, index) => (
                <StyledTableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.totalSalesExGst`}
                    name={`fiscalQuarters.${index}.totalSalesExGst`}
                    control={control}
                    decimalScale={0}
                    placeholder="0"
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                  />
                </StyledTableCell>
              ))}
              <StyledTableCell>
                <Typography align="right">{results?.totals.totalSalesExGst.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography>GST on Sales</Typography>
              </StickyTableCell>
              {fields.map((f, index) => (
                <StyledTableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.gstOnSales`}
                    name={`fiscalQuarters.${index}.gstOnSales`}
                    control={control}
                    decimalScale={0}
                    placeholder="0"
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                  />
                </StyledTableCell>
              ))}
              <StyledTableCell>
                <Typography align="right">{results?.totals.gstOnSales.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2">Sales Inc GST</Typography>
              </StickyTableCell>
              {quarters.map((quarter, index) => (
                <StyledTableCell key={`gstOnSales-${quarter.endDate}`}>
                  <Typography align="right" variant="body2">
                    {results?.quarterlyTotals?.[index]?.salesIncGst.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell>
                <Typography align="right" variant="body2">
                  {results?.totals.salesIncGst.currency}
                </Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2">Expenses</Typography>
              </StickyTableCell>
              <StyledTableCell colSpan={5}></StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography>Non-Capital / Capital Purchases ex GST</Typography>
              </StickyTableCell>
              {fields.map((f, index) => (
                <StyledTableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.totalPurchasesExGst`}
                    name={`fiscalQuarters.${index}.totalPurchasesExGst`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                    decimalScale={0}
                    placeholder="0"
                  />
                </StyledTableCell>
              ))}
              <StickyTableCell>
                <Typography align="right">{results?.totals.totalPurchasesExGst.currency}</Typography>
              </StickyTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography>GST on Purchases</Typography>
              </StickyTableCell>
              {fields.map((f, index) => (
                <StyledTableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.gstOnPurchases`}
                    name={`fiscalQuarters.${index}.gstOnPurchases`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                    decimalScale={0}
                    placeholder="0"
                  />
                </StyledTableCell>
              ))}
              <StyledTableCell>
                <Typography align="right">{results?.totals.gstOnPurchases.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2">Purchases Inc GST</Typography>
              </StickyTableCell>
              {quarters.map((quarter, index) => (
                <StyledTableCell key={`purchasesNetOfGst-${quarter.endDate}`}>
                  <Typography variant="body2" align="right">
                    {results?.quarterlyTotals?.[index]?.purchasesIncGst.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell>
                <Typography variant="body2" align="right">
                  {results?.totals.purchasesIncGst.currency}
                </Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography>{`Adjustments (Ex GST)`}</Typography>
              </StickyTableCell>
              {fields.map((f, index) => (
                <StyledTableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.adjustments`}
                    name={`fiscalQuarters.${index}.adjustments`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                    decimalScale={0}
                    placeholder="0"
                    allowNegative={true}
                  />
                </StyledTableCell>
              ))}
              <StyledTableCell>
                <Typography align="right">{results?.totals.adjustments.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography>Salary & Wages</Typography>
              </StickyTableCell>
              {fields.map((f, index) => (
                <StyledTableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.salariesAndWages`}
                    name={`fiscalQuarters.${index}.salariesAndWages`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                    decimalScale={0}
                    placeholder="0"
                  />
                </StyledTableCell>
              ))}
              <StyledTableCell>
                <Typography align="right">{results?.totals.salariesAndWages.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2">Total Expenses Ex GST</Typography>
              </StickyTableCell>
              {quarters.map((quarter, index) => (
                <StyledTableCell key={`totalExpensesNetOfGst-${quarter.endDate}`} align="right">
                  <Typography variant="body2">
                    {results?.quarterlyTotals?.[index]?.totalExpensesExGst.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell>
                <Typography variant="body2" align="right">
                  {results?.totals.totalExpensesExGst.currency}
                </Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow sx={{ backgroundColor: grey[100] }}>
              <StickyTableCell sx={{ backgroundColor: grey[100], zIndex: 10 }}>
                <Typography variant="body2">BAS Profit</Typography>
              </StickyTableCell>
              {quarters.map((quarter, index) => (
                <StyledTableCell key={`basProfit-${quarter.endDate}`} sx={{ backgroundColor: grey[100], zIndex: 10 }}>
                  <Typography variant="body2" align="right">
                    {results?.quarterlyTotals?.[index]?.basProfit.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell sx={{ backgroundColor: grey[100], zIndex: 10 }}>
                <Typography variant="body2" align="right">
                  {results?.totals.basProfit.currency}
                </Typography>
              </StyledTableCell>
            </TableRow>
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
