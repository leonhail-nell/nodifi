import { CurrencyField, FieldWrapper, type BASCalculatorFormSchemaType } from '@/components';
import { BASCalculatorQuarterOption, BASCalculatorSelectedQuartersOption } from '@/types';
import { Add, RemoveCircleOutline } from '@mui/icons-material';
import {
  Autocomplete,
  Box,
  Button,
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
import { useCallback } from 'react';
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
  quarters: BASCalculatorSelectedQuartersOption[];
  addQuarter: () => void;
  removeQuarter: (index?: number) => void;
  updateQuarter: (value?: BASCalculatorQuarterOption, index?: number) => void;
}

export const BASCalculatorForm = ({
  results,
  quarters,
  addQuarter,
  removeQuarter,
  updateQuarter,
}: BASCalculatorFormProps) => {
  const { formState, register, control } = useFormContext<BASCalculatorFormSchemaType>();

  const { fields } = useFieldArray({
    name: 'fiscalQuarters',
    control,
  });

  const getQuarterOptionLabel = useCallback((option: BASCalculatorQuarterOption): string => {
    return `${format(option.startDate, 'MMM')} - ${format(option.endDate, 'MMM')}`;
  }, []);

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
              <StickyTableCell sx={{ minWidth: 280 }} />
              {quarters.map((q, index) => (
                <StyledTableCell
                  width="100%"
                  key={`quarter-${index}-${q.selected?.endDate}`}
                  sx={{ position: 'static' }}
                  onClick={(e) => e.stopPropagation()}
                >
                  <Stack direction={'row'} spacing={8} justifyContent={'flex-end'}>
                    <Typography variant="body2">Quarter</Typography>
                    {index === quarters.length - 1 && index !== 0 ? (
                      <RemoveCircleOutline
                        fontSize="small"
                        data-testid={'bas-form-remove-button'}
                        sx={(theme) => ({ color: theme.palette.error.main })}
                        onClick={() => removeQuarter(index)}
                      />
                    ) : (
                      <Box sx={{ width: 24 }} />
                    )}
                  </Stack>
                </StyledTableCell>
              ))}
              <StyledTableCell sx={{ minWidth: 140 }} />
              <StyledTableCell sx={{ minWidth: 160 }}>
                <Typography variant="body2" align="right">
                  Total
                </Typography>
              </StyledTableCell>
            </TableRow>
          </TableHead>
          <TableBody>
            <TableRow>
              <StickyTableCell sx={{ borderBottom: 0 }} />
              {quarters.map((q, index) => (
                <StyledTableCell sx={{ borderBottom: 0 }} key={`quarter-select-${q.selected?.endDate}-${index}`}>
                  <Stack direction="row" justifyContent="flex-end">
                    <FieldWrapper
                      fieldId="quarterSelect"
                      sx={{ width: 140 }}
                      renderField={() => (
                        <Autocomplete
                          disableClearable
                          id="quarterSelect"
                          value={q.selected}
                          onChange={(_, option) => updateQuarter(option, index)}
                          options={q.quarters}
                          getOptionLabel={(option: BASCalculatorQuarterOption) => getQuarterOptionLabel(option)}
                          renderOption={(props, option: BASCalculatorQuarterOption) => (
                            <li {...props}>{getQuarterOptionLabel(option)}</li>
                          )}
                          fullWidth
                          renderInput={(params) => <TextField {...params} />}
                        />
                      )}
                    />
                  </Stack>
                </StyledTableCell>
              ))}
              <StyledTableCell sx={{ borderBottom: 0 }}>
                {quarters.length < 4 && (
                  <Button
                    data-testid={'bas-form-add-button'}
                    variant={'light'}
                    onClick={addQuarter}
                    startIcon={<Add />}
                    sx={{ marginBottom: 1.5 }}
                  >
                    Quarter
                  </Button>
                )}
              </StyledTableCell>
              <StyledTableCell sx={{ borderBottom: 0 }} colSpan={3} />
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2">Income</Typography>
              </StickyTableCell>
              <StyledTableCell colSpan={12} />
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
              <StyledTableCell colSpan={4}>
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
              <StyledTableCell colSpan={4}>
                <Typography align="right">{results?.totals.gstOnSales.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell sx={{ borderBottom: 0 }}>
                <Typography variant="body2" sx={{ paddingLeft: 2, paddingBottom: 2 }}>
                  Sales Inc GST
                </Typography>
              </StickyTableCell>
              {quarters.map((quarter, index) => (
                <StyledTableCell sx={{ borderBottom: 0 }} key={`gstOnSales-${quarter.selected?.endDate}-${index}`}>
                  <Typography align="right" variant="body2">
                    {results?.quarterlyTotals?.[index]?.salesIncGst.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell sx={{ borderBottom: 0 }} colSpan={4}>
                <Typography align="right" variant="body2">
                  {results?.totals.salesIncGst.currency}
                </Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2">Expenses</Typography>
              </StickyTableCell>
              <StyledTableCell colSpan={12} />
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
              <StickyTableCell colSpan={4}>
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
              <StyledTableCell colSpan={4}>
                <Typography align="right">{results?.totals.gstOnPurchases.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2" sx={{ paddingLeft: 2 }}>
                  Purchases Inc GST
                </Typography>
              </StickyTableCell>
              {quarters.map((quarter, index) => (
                <StyledTableCell key={`purchasesNetOfGst-${quarter.selected?.endDate}-${index}`}>
                  <Typography variant="body2" align="right">
                    {results?.quarterlyTotals?.[index]?.purchasesIncGst.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell colSpan={4}>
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
              <StyledTableCell colSpan={4}>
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
              <StyledTableCell colSpan={4}>
                <Typography align="right">{results?.totals.salariesAndWages.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2">Total Expenses Ex GST</Typography>
              </StickyTableCell>
              {quarters.map((quarter, index) => (
                <StyledTableCell key={`totalExpensesNetOfGst-${quarter.selected?.endDate}-${index}`} align="right">
                  <Typography variant="body2">
                    {results?.quarterlyTotals?.[index]?.totalExpensesExGst.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell colSpan={4}>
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
                <StyledTableCell
                  key={`basProfit-${quarter.selected?.endDate}-${index}`}
                  sx={{ backgroundColor: grey[100], zIndex: 10 }}
                >
                  <Typography variant="body2" align="right">
                    {results?.quarterlyTotals?.[index]?.basProfit.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell sx={{ backgroundColor: grey[100], zIndex: 10 }} colSpan={4}>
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
