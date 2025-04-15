import Add from '@mui/icons-material/Add';
import RemoveCircleOutline from '@mui/icons-material/RemoveCircleOutline';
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
import { CalculatorsEnumsCalculatorType } from '@nodifi/types';
import debounce from 'lodash/debounce';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { Controller, useFieldArray, useFormContext } from 'react-hook-form';
import { useParams } from 'react-router-dom';
import { defaultFiscalQuarter, quarterOptions } from '../../constants';
import { useBASCalculator, useGetCalculatorApplicants } from '../../hooks';
import { BusinessActivityStatementFormSchemaType } from '../../schemas';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { BusinessNameAndDescription } from './BusinessNameAndDescription.component';

const StyledTableCell = styled(TableCell)<TableCellProps>(({ theme }) => ({
  zIndex: 1,
  background: theme.palette.background.paper,
}));

const StickyTableCell = styled(TableCell)<TableCellProps>(({ theme }) => ({
  position: 'sticky',
  left: 0,
  zIndex: 1,
  background: theme.palette.background.paper,
}));

export const BASCalculatorForm = () => {
  const { application } = useParams();
  const [formState, setFormState] = useState<{ input: BusinessActivityStatementFormSchemaType }>();
  const { data: existingBusinesses } = useGetCalculatorApplicants(
    application,
    CalculatorsEnumsCalculatorType.BusinessActivityStatement
  );

  const { control, watch, handleSubmit } = useFormContext<{
    input: BusinessActivityStatementFormSchemaType;
  }>();

  const { fields, append, remove } = useFieldArray({
    name: 'input.fiscalQuarters',
    control,
  });

  const fiscalQuartersFields = watch('input.fiscalQuarters');

  const { data: basCalculatorData } = useBASCalculator(formState);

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

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(
          (data) => {
            setFormState(data);
          },
          (errors) => console.error('Form errors: ', errors)
        )();
      }, 200),
    [handleSubmit, setFormState]
  );

  useEffect(() => {
    const formWatch = watch(() => {
      debouncedHandleSubmit();

      return;
    });

    return () => formWatch.unsubscribe();
  }, [watch, debouncedHandleSubmit]);

  return (
    <Stack mb={2}>
      <BusinessNameAndDescription existingBusinesses={existingBusinesses?.availableApplicants} />

      <TableContainer sx={{ width: '100%', margin: 'auto' }}>
        <Table stickyHeader>
          <TableHead sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })}>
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
                      sx={{ width: 180 }}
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
                    id={`fiscalQuarters.${index}.totalSalesExGst`}
                    name={`input.fiscalQuarters.${index}.totalSalesExGst`}
                    control={control}
                    placeholder="0"
                    sx={{
                      width: '180px',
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
                    id={`fiscalQuarters.${index}.totalPurchasesExGst`}
                    name={`input.fiscalQuarters.${index}.totalPurchasesExGst`}
                    fullWidth
                    sx={{
                      width: '180px',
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
                    id={`fiscalQuarters.${index}.adjustments`}
                    name={`input.fiscalQuarters.${index}.adjustments`}
                    fullWidth
                    sx={{
                      width: '180px',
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
                    id={`fiscalQuarters.${index}.salariesAndWages`}
                    name={`input.fiscalQuarters.${index}.salariesAndWages`}
                    fullWidth
                    sx={{
                      width: '180px',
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
            <TableRow sx={(theme) => ({ backgroundColor: theme.palette.grey[100] })}>
              <StickyTableCell sx={(theme) => ({ backgroundColor: theme.palette.grey[100], zIndex: 10 })}>
                <Typography variant="body2">BAS Profit</Typography>
              </StickyTableCell>
              {fields.map((quarter, index) => (
                <StyledTableCell
                  key={`basProfit-${quarter.endDate}-${index}`}
                  sx={(theme) => ({ backgroundColor: theme.palette.grey[100], zIndex: 10 })}
                >
                  <Typography variant="body2" align="right">
                    {basCalculatorData?.quarterlyTotals?.[index]?.basProfit.currency}
                  </Typography>
                </StyledTableCell>
              ))}
              <StyledTableCell sx={(theme) => ({ backgroundColor: theme.palette.grey[100], zIndex: 10 })} colSpan={4}>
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
