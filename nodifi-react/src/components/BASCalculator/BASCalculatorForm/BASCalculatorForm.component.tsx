import { CurrencyField, FieldWrapper, type BusinessActivityStatementFormSchemaType } from '@/components';
import { useBASCalculator, useDebounce } from '@/hooks';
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
import { add, eachQuarterOfInterval, endOfQuarter, format, startOfQuarter } from 'date-fns';
import { useCallback, useEffect, useState } from 'react';
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';

const StyledTableCell = styled(TableCell)<TableCellProps>(({ theme }) => ({
  zIndex: 1,
  background: theme.palette.background.paper,
}));

const StickyTableCell = styled(StyledTableCell)<TableCellProps>(() => ({
  position: 'sticky',
  left: 0,
}));

const defaultFiscalQuarter = {
  startDate: '',
  quarter: 1,
  endDate: format(new Date(), 'yyyy-MM-dd'),
  totalSalesExGst: '',
  gstOnSales: '',
  totalPurchasesExGst: '',
  gstOnPurchases: '',
  adjustments: '',
  salariesAndWages: '',
};

const fiscalStart = new Date(new Date().getFullYear(), 6, 1);

const quarterOptions = eachQuarterOfInterval({
  start: fiscalStart,
  end: add(fiscalStart, { years: 1, days: -1 }),
}).map((quarterDate) => ({
  startDate: format(startOfQuarter(quarterDate), 'yyyy-MM-dd'),
  endDate: format(endOfQuarter(quarterDate), 'yyyy-MM-dd'),
  label: `${format(startOfQuarter(quarterDate), 'MMM')} - ${format(endOfQuarter(quarterDate), 'MMM')}`,
}));

export const BASCalculatorForm = () => {
  const [formState, setFormState] = useState<{ input: BusinessActivityStatementFormSchemaType }>();

  const debouncedFormState = useDebounce(formState, 100);

  const {
    formState: { errors },
    register,
    control,
    watch,
    handleSubmit,
  } = useFormContext<{
    input: BusinessActivityStatementFormSchemaType;
  }>();

  const { fields, append, remove } = useFieldArray({
    name: 'input.fiscalQuarters',
    control,
  });

  const fiscalQuartersFields = watch('input.fiscalQuarters');

  const { data: basCalculatorData } = useBASCalculator(debouncedFormState);

  const shouldAppendField = useCallback(
    (index: number) => {
      return !fiscalQuartersFields[index + 1];
    },
    [fiscalQuartersFields]
  );

  const handleAddFieldArray = useCallback(
    (index: number) => {
      if (shouldAppendField(index)) {
        append(
          {
            ...defaultFiscalQuarter,
          },
          { shouldFocus: false }
        );
      }
    },
    [append, shouldAppendField]
  );

  const handleRemoveFieldArray = useCallback(
    (index: number) => {
      remove(index);
    },
    [remove]
  );

  useEffect(() => {
    const formWatch = watch(() => {
      handleSubmit(
        (data) => {
          setFormState(data);
        },
        (error) => console.log('hook form error: ', error)
      )();

      return () => formWatch.unsubscribe();
    });
  }, [fields, append, watch, handleSubmit]);

  return (
    <Stack mb={2}>
      <FieldWrapper
        fieldId="name"
        label="Name"
        error={!!errors.input?.name}
        errorMessage={errors.input?.name?.message}
        renderField={(error) => <TextField {...register('input.name')} error={error} />}
      />
      <FieldWrapper
        fieldId="description"
        label="Description"
        error={!!errors.input?.description}
        errorMessage={errors.input?.description?.message}
        renderField={(error) => <TextField {...register('input.description')} multiline rows={1} error={error} />}
      />
      <TableContainer sx={{ width: '100%', margin: 'auto' }}>
        <Table stickyHeader>
          <TableHead sx={{ backgroundColor: grey[100] }}>
            <TableRow>
              <StickyTableCell sx={{ minWidth: 320 }} />
              {fields.map((q, index) => (
                <StyledTableCell
                  width="100%"
                  key={`quarter-${index}-${q.endDate}`}
                  sx={{ position: 'static' }}
                  onClick={(e) => e.stopPropagation()}
                >
                  <Stack direction={'row'} spacing={8} justifyContent={'flex-end'}>
                    <Typography variant="body2">Quarter</Typography>
                    {index === fields.length - 1 && index !== 0 ? (
                      <RemoveCircleOutline
                        fontSize="small"
                        data-testid={'bas-form-remove-button'}
                        sx={(theme) => ({ color: theme.palette.error.main })}
                        onClick={() => handleRemoveFieldArray(index)}
                      />
                    ) : (
                      <Box sx={{ width: 24 }} />
                    )}
                  </Stack>
                </StyledTableCell>
              ))}
              <StyledTableCell />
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
              {fields.map((q, index) => (
                <StyledTableCell sx={{ borderBottom: 0 }} key={`quarter-select-${q.endDate}-${index}`}>
                  <Stack direction="row" justifyContent="flex-end">
                    <FieldWrapper
                      fieldId="quarterSelect"
                      sx={{ width: 140 }}
                      renderField={() => (
                        <Controller
                          control={control}
                          name={`input.fiscalQuarters.${index}.endDate`}
                          render={({ field }) => (
                            <Autocomplete
                              disableClearable
                              id="quarterSelect"
                              value={quarterOptions.find((o) => o.endDate === field.value)}
                              isOptionEqualToValue={(option, value) => option.startDate === value.startDate}
                              onChange={(_, data) => field.onChange(data.endDate)}
                              options={quarterOptions}
                              getOptionLabel={(option) => option.label}
                              renderOption={(props, option) => <li {...props}>{option.label}</li>}
                              fullWidth
                              renderInput={(params) => <TextField {...params} />}
                            />
                          )}
                        />
                      )}
                    />
                  </Stack>
                </StyledTableCell>
              ))}

              <StyledTableCell sx={{ borderBottom: 0 }}>
                {fields.length < 4 && (
                  <Button
                    data-testid={'bas-form-add-button'}
                    variant={'light'}
                    onClick={() => handleAddFieldArray(fields.length)}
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
                <Typography variant="body2">{'Total Sales (ex GST)'}</Typography>
              </StickyTableCell>
              {fields.map((_, index) => (
                <StyledTableCell key={`totalSalesExGst-${index}`} align="right">
                  <CurrencyField
                    maxValue={999999999}
                    id={`fiscalQuarters.${index}.totalSalesExGst`}
                    name={`input.fiscalQuarters.${index}.totalSalesExGst`}
                    control={control}
                    placeholder="0"
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                  />
                </StyledTableCell>
              ))}
              <StyledTableCell colSpan={4}>
                <Typography align="right">{basCalculatorData?.totals.totalSalesExGst.currency}</Typography>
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
                <Typography>{'Non-Capital / Capital Purchases (ex GST)'}</Typography>
              </StickyTableCell>
              {fields.map((_, index) => (
                <StyledTableCell key={`totalPurchasesExGst-${index}`} align="right">
                  <CurrencyField
                    maxValue={999999999}
                    id={`fiscalQuarters.${index}.totalPurchasesExGst`}
                    name={`input.fiscalQuarters.${index}.totalPurchasesExGst`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                    placeholder="0"
                  />
                </StyledTableCell>
              ))}
              <StickyTableCell colSpan={4}>
                <Typography align="right">{basCalculatorData?.totals.totalPurchasesExGst.currency}</Typography>
              </StickyTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography>{`Adjustments (Ex GST)`}</Typography>
              </StickyTableCell>
              {fields.map((_, index) => (
                <StyledTableCell key={`adjustements-${index}`} align="right">
                  <CurrencyField
                    maxValue={999999999}
                    id={`fiscalQuarters.${index}.adjustments`}
                    name={`input.fiscalQuarters.${index}.adjustments`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                    placeholder="0"
                    allowNegative={true}
                  />
                </StyledTableCell>
              ))}
              <StyledTableCell colSpan={4}>
                <Typography align="right">{basCalculatorData?.totals.adjustments.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography>Salary & Wages</Typography>
              </StickyTableCell>
              {fields.map((_, index) => (
                <StyledTableCell key={`salariesAndWages-${index}`} align="right">
                  <CurrencyField
                    maxValue={999999999}
                    id={`fiscalQuarters.${index}.salariesAndWages`}
                    name={`input.fiscalQuarters.${index}.salariesAndWages`}
                    fullWidth
                    sx={{
                      width: '140px',
                      alignSelf: 'end',
                    }}
                    control={control}
                    placeholder="0"
                  />
                </StyledTableCell>
              ))}
              <StyledTableCell colSpan={4}>
                <Typography align="right">{basCalculatorData?.totals.salariesAndWages.currency}</Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow>
              <StickyTableCell>
                <Typography variant="body2">{'Total Expenses (ex GST)'}</Typography>
              </StickyTableCell>
              {fields.map((quarter, index) => (
                <StyledTableCell key={`totalExpensesNetOfGst-${quarter.endDate}-${index}`} align="right">
                  <Typography variant="body2">
                    {basCalculatorData?.quarterlyTotals?.[index]?.totalExpensesExGst.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell colSpan={4}>
                <Typography variant="body2" align="right">
                  {basCalculatorData?.totals.totalExpensesExGst.currency}
                </Typography>
              </StyledTableCell>
            </TableRow>
            <TableRow sx={{ backgroundColor: grey[100] }}>
              <StickyTableCell sx={{ backgroundColor: grey[100], zIndex: 10 }}>
                <Typography variant="body2">BAS Profit</Typography>
              </StickyTableCell>
              {fields.map((quarter, index) => (
                <StyledTableCell
                  key={`basProfit-${quarter.endDate}-${index}`}
                  sx={{ backgroundColor: grey[100], zIndex: 10 }}
                >
                  <Typography variant="body2" align="right">
                    {basCalculatorData?.quarterlyTotals?.[index]?.basProfit.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell sx={{ backgroundColor: grey[100], zIndex: 10 }} colSpan={4}>
                <Typography variant="body2" align="right">
                  {basCalculatorData?.totals.basProfit.currency}
                </Typography>
              </StyledTableCell>
            </TableRow>
          </TableBody>
        </Table>
      </TableContainer>
    </Stack>
  );
};
