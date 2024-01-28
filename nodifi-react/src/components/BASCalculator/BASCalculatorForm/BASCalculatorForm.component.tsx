import { CurrencyField, FieldWrapper, type BASCalculatorFormSchemaType } from '@/components';
import { BASCalculatorQuarterOption } from '@/types';
import {
  MenuItem,
  Select,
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
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';

const StyledTableCell = styled(TableCell)<TableCellProps>(({ theme }) => ({
  position: 'sticky',
  left: 0,
  zIndex: 1,
  background: theme.palette.background.paper,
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
    <Stack>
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
      <TableContainer sx={{ width: '100%', margin: 'auto', maxHeight: 'calc(100vh - 390px)' }}>
        <Table stickyHeader>
          <TableHead sx={{ backgroundColor: grey[100] }}>
            <TableRow>
              <StyledTableCell sx={{ zIndex: 10 }}>
                <Typography variant="body2">Item</Typography>
              </StyledTableCell>
              {quarters.map((quarter) => (
                <TableCell key={`item-${quarter.endDate}`}>
                  <Typography variant="body2" align="right">
                    Quarter {quarter.quarter}
                  </Typography>
                </TableCell>
              ))}
              <TableCell width={140}>
                <Typography variant="body2" align="right">
                  Total
                </Typography>
              </TableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            <TableRow>
              <StyledTableCell>
                <Typography>Period</Typography>
              </StyledTableCell>
              {quarters.map((quarter) => (
                <TableCell key={`period-${quarter.endDate}`}>
                  <Typography align="right">
                    {format(quarter.startDate, 'MMM')} - {format(quarter.endDate, 'MMM')}{' '}
                    {format(quarter.startDate, 'yyyy')}
                  </Typography>
                </TableCell>
              ))}
              <TableCell></TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography variant="body2">BAS Item</Typography>
              </StyledTableCell>
              <TableCell colSpan={5}></TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography>Total Sales</Typography>
              </StyledTableCell>
              {fields.map((f, index) => (
                <TableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.totalSales`}
                    name={`fiscalQuarters.${index}.totalSales`}
                    control={control}
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                  />
                </TableCell>
              ))}
              <TableCell>
                <Typography align="right">{results?.totals.totalSales.currency}</Typography>
              </TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography>Total Sales Includes GST</Typography>
              </StyledTableCell>
              {fields.map((f, index) => (
                <TableCell key={f.id} align="right">
                  <Controller
                    control={control}
                    name={`fiscalQuarters.${index}.totalSalesIncludesGst`}
                    render={({ field: { value, onChange, ...field } }) => (
                      <Select
                        id={`fiscalQuarters.${index}.totalSalesIncludesGst`}
                        {...field}
                        value={value ? 1 : 0}
                        size="small"
                        sx={{
                          width: '140px',
                          alignSelf: 'end',
                        }}
                        onChange={(event) => {
                          onChange(!!event.target.value);
                        }}
                      >
                        <MenuItem value={1}>
                          <Typography align="left">Yes</Typography>
                        </MenuItem>
                        <MenuItem value={0}>
                          <Typography align="left">No</Typography>
                        </MenuItem>
                      </Select>
                    )}
                  />
                </TableCell>
              ))}
              <TableCell></TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography>GST on Sales</Typography>
              </StyledTableCell>
              {quarters.map((quarter, index) => (
                <TableCell key={`gstOnSales-${quarter.endDate}`}>
                  <Typography align="right">{results?.quarterlyTotals?.[index]?.gstOnSales.currency}</Typography>
                </TableCell>
              ))}
              <TableCell>
                <Typography align="right">{results?.totals.gstOnSales.currency}</Typography>
              </TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography variant="body2">Sales Net of GST</Typography>
              </StyledTableCell>
              {quarters.map((quarter, index) => (
                <TableCell key={`salesNetOfGst-${quarter.endDate}`} align="right">
                  <Typography variant="body2">{results?.quarterlyTotals?.[index]?.salesNetOfGst.currency}</Typography>
                </TableCell>
              ))}
              <TableCell>
                <Typography variant="body2" align="right">
                  {results?.totals.salesNetOfGst.currency}
                </Typography>
              </TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography variant="body2">Less</Typography>
              </StyledTableCell>
              <TableCell colSpan={5}></TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography>Non-Capital / Capital Purchases</Typography>
              </StyledTableCell>
              {fields.map((f, index) => (
                <TableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.totalPurchases`}
                    name={`fiscalQuarters.${index}.totalPurchases`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                  />
                </TableCell>
              ))}
              <TableCell>
                <Typography align="right">{results?.totals.totalPurchases.currency}</Typography>
              </TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography>Total Purchases Includes GST</Typography>
              </StyledTableCell>
              {fields.map((f, index) => (
                <TableCell key={f.id} align="right">
                  <Controller
                    control={control}
                    name={`fiscalQuarters.${index}.totalPurchasesIncludesGst`}
                    render={({ field: { value, onChange, ...field } }) => (
                      <Select
                        id={`fiscalQuarters.${index}.totalPurchasesIncludesGst`}
                        {...field}
                        value={value ? 1 : 0}
                        size="small"
                        sx={{
                          width: '140px',
                          alignSelf: 'end',
                        }}
                        onChange={(event) => {
                          onChange(!!event.target.value);
                        }}
                      >
                        <MenuItem value={1}>
                          <Typography align="left">Yes</Typography>
                        </MenuItem>
                        <MenuItem value={0}>
                          <Typography align="left">No</Typography>
                        </MenuItem>
                      </Select>
                    )}
                  />
                </TableCell>
              ))}
              <TableCell></TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography>GST on Purchases</Typography>
              </StyledTableCell>
              {quarters.map((quarter, index) => (
                <TableCell key={`gstOnPurchases-${quarter.endDate}`}>
                  <Typography align="right">{results?.quarterlyTotals?.[index]?.gstOnPurchases.currency}</Typography>
                </TableCell>
              ))}
              <TableCell>
                <Typography align="right">{results?.totals.gstOnPurchases.currency}</Typography>
              </TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography variant="body2">Purchases Net of GST</Typography>
              </StyledTableCell>
              {quarters.map((quarter, index) => (
                <TableCell key={`purchasesNetOfGst-${quarter.endDate}`}>
                  <Typography variant="body2" align="right">
                    {results?.quarterlyTotals?.[index]?.purchasesNetOfGst.currency}
                  </Typography>
                </TableCell>
              ))}
              <TableCell>
                <Typography variant="body2" align="right">
                  {results?.totals.purchasesNetOfGst.currency}
                </Typography>
              </TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography>{`Adjustments (Net of GST)`}</Typography>
              </StyledTableCell>
              {fields.map((f, index) => (
                <TableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.adjustments`}
                    name={`fiscalQuarters.${index}.adjustments`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                  />
                </TableCell>
              ))}
              <TableCell>
                <Typography align="right">{results?.totals.adjustments.currency}</Typography>
              </TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography>Salary & Wages</Typography>
              </StyledTableCell>
              {fields.map((f, index) => (
                <TableCell key={f.id} align="right">
                  <CurrencyField
                    id={`fiscalQuarters.${index}.salariesAndWages`}
                    name={`fiscalQuarters.${index}.salariesAndWages`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                  />
                </TableCell>
              ))}
              <TableCell>
                <Typography align="right">{results?.totals.salariesAndWages.currency}</Typography>
              </TableCell>
            </TableRow>
            <TableRow>
              <StyledTableCell>
                <Typography variant="body2">Total Expenses Net of GST</Typography>
              </StyledTableCell>
              {quarters.map((quarter, index) => (
                <TableCell key={`totalExpensesNetOfGst-${quarter.endDate}`} align="right">
                  <Typography variant="body2">
                    {results?.quarterlyTotals?.[index]?.totalExpensesNetOfGst.currency}
                  </Typography>
                </TableCell>
              ))}
              <TableCell>
                <Typography variant="body2" align="right">
                  {results?.totals.totalExpensesNetOfGst.currency}
                </Typography>
              </TableCell>
            </TableRow>
            <TableRow sx={{ backgroundColor: grey[100] }}>
              <StyledTableCell sx={{ backgroundColor: grey[100], zIndex: 10 }}>
                <Typography variant="body2">BAS Profit</Typography>
              </StyledTableCell>
              {quarters.map((quarter, index) => (
                <TableCell key={`basProfit-${quarter.endDate}`}>
                  <Typography variant="body2" align="right">
                    {results?.quarterlyTotals?.[index]?.basProfit.currency}
                  </Typography>
                </TableCell>
              ))}
              <TableCell>
                <Typography variant="body2" align="right">
                  {results?.totals.basProfit.currency}
                </Typography>
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
