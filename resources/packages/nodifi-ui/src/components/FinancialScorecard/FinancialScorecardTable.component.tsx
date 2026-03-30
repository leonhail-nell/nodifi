import EditOutlined from '@mui/icons-material/EditOutlined';
import {
  Autocomplete,
  Box,
  Button,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableRow,
  TextField,
  Typography,
} from '@mui/material';
import {
  CalculatorsFinancialScorecardsEnumsDataType,
  TypeOfCalculatorsFinancialScorecardsEnumsDataType,
} from '@nodifi/types';
import { formatCurrency } from '@nodifi/utils';
import { useCallback, useState } from 'react';
import { Controller, useFormContext, useFormState } from 'react-hook-form';
import { DEFAULT_COLUMN_WIDTH, Modal } from '../../constants';
import { useModal } from '../../hooks';
import { UseModalReturn } from '../../hooks/useModal';
import {
  CollectedPeriodsType,
  FinancialScorecardFormSchemaType,
  IncomeExpenseAdjustmentSchemaType,
} from '../../schemas';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { MaskedNumberField } from '../Forms/MaskedNumberField.component';
import { AnnualiseDataDrawer } from './AnnualiseDataDrawer.component';
import { AnnualisedDataCommentsDrawer } from './AnnualisedDataCommentsDrawer.component';
import { IncomeAdjustmentDrawer } from './IncomeAdjustmentDrawer.component';

interface FinancialScorecardTableProps {
  scorecardData?: App.Calculators.FinancialScorecards.Data.Scorecard;
  annualisedDrawerMethods: UseModalReturn;
  commentaryDrawerMethods: UseModalReturn;
}

export const FinancialScorecardTable = ({
  scorecardData,
  annualisedDrawerMethods,
  commentaryDrawerMethods,
}: FinancialScorecardTableProps) => {
  const [currentPeriodIndex, setCurrentPeriodIndex] = useState<number>(0);
  const currentFormState = useState<{ input: FinancialScorecardFormSchemaType }>();
  const [, setCurrentState] = currentFormState;
  const [open] = useModal(Modal.IncomeExpenseAdjustmentDrawer);

  const { control, getValues, setValue, watch } = useFormContext<{ input: FinancialScorecardFormSchemaType }>();

  const { errors } = useFormState({ control });

  const [setCommentsOpen, closeComments, isCommentsOpen] = commentaryDrawerMethods;
  const [setAnnualiseDataOpen, closeAnnualiseData, isAnnualiseDataOpen] = annualisedDrawerMethods;

  const periods = watch('input.periods');
  const collectedIncomeExpenseAdjustments = getValues('input.collectedIncomeExpenseAdjustments');

  const mapIncomeAdjustments = useCallback(
    (collectedAdjustments: IncomeExpenseAdjustmentSchemaType['incomeAdjustments']) => {
      return collectedAdjustments?.map((collectedAdjustment) => ({
        ...collectedAdjustment,
        periods:
          periods?.map((period) => {
            const adjustment = period.incomeExpenseAdjustments.find((adj) => adj.id === collectedAdjustment.id);
            return {
              year: period.year,
              amount: adjustment?.amount ?? '',
            };
          }) ?? [],
      }));
    },
    [periods]
  );

  const handleAnnualiseDataDrawerOpen = useCallback(
    (index: number) => {
      setCurrentState(getValues());
      setCurrentPeriodIndex(index);
      setAnnualiseDataOpen();
    },
    [getValues, setAnnualiseDataOpen, setCurrentState]
  );

  const handleCommentsOpen = useCallback(
    (index: number) => {
      setCurrentPeriodIndex(index);
      setCommentsOpen();
    },
    [setCommentsOpen]
  );

  const handleAnnualiseDataDrawerClose = useCallback(() => {
    setCurrentState(undefined);
    closeAnnualiseData();
  }, [closeAnnualiseData, setCurrentState]);

  const handleSaveIncomeAdjustments = useCallback(
    (data: IncomeExpenseAdjustmentSchemaType['incomeAdjustments']) => {
      const existingAdjustments = getValues('input.collectedIncomeExpenseAdjustments') || [];

      const syncedAdjustments = data.map((adjustment) => {
        const existingAdjustment = existingAdjustments.find((existing) => existing.id === adjustment.id);

        if (!existingAdjustment) {
          adjustment.periods = adjustment.periods.filter((period) => period.amount !== '');
          return adjustment;
        }

        return {
          ...adjustment,
          periods: [
            ...existingAdjustment.periods.filter((period) => !adjustment.periods.some((p) => p.year === period.year)),
            ...adjustment.periods.filter((period) => period.amount !== ''),
          ],
        };
      });

      setValue('input.collectedIncomeExpenseAdjustments', syncedAdjustments);

      const periods = getValues('input.periods');

      setValue(
        'input.periods',
        periods.map((period) => ({
          ...period,
          incomeExpenseAdjustments: syncedAdjustments.map((adjustment) => ({
            id: adjustment.id,
            description: adjustment.description,
            amount: adjustment.periods.find((p) => p.year === period.year)?.amount ?? '0',
          })),
        }))
      );
    },
    [getValues, setValue]
  );

  const handleDeleteIncomeExpense = useCallback(
    (id: string) => {
      const existingAdjustments = structuredClone(getValues('input.collectedIncomeExpenseAdjustments') || []);
      const existingCollectedPeriods = structuredClone(getValues('input.collectedPeriods') || {});

      // Remove the adjustment from the collected periods
      const updatedCollectedPeriods = Object.keys(existingCollectedPeriods).reduce(
        (acc: CollectedPeriodsType, year) => {
          const period = existingCollectedPeriods[year];

          if (period && acc) {
            acc[year] = {
              ...period,
              incomeExpenseAdjustments: period.incomeExpenseAdjustments.filter((adjustment) => adjustment.id !== id),
            };
          }

          return acc;
        },
        {}
      );
      setValue('input.collectedPeriods', updatedCollectedPeriods);

      // Remove the adjustment from the collected adjustments
      setValue(
        'input.collectedIncomeExpenseAdjustments',
        existingAdjustments.filter((existing) => existing.id !== id)
      );
    },
    [getValues, setValue]
  );

  return (
    <>
      <Table
        data-testid="financial-scorecard-table"
        stickyHeader
        sx={{
          '& .MuiTableRow-root': {
            '&:hover': {
              background: 'transparent',
            },
          },
        }}
      >
        <TableHead>
          <TableRow>
            <TableCell width={500}></TableCell>
            {!!periods.length &&
              periods.map((period, index) => (
                <TableCell
                  key={`period-${index}`}
                  width={DEFAULT_COLUMN_WIDTH}
                  align={'right'}
                  data-testid={`period-header-cell-${index}`}
                >
                  {period.year}
                </TableCell>
              ))}
          </TableRow>
        </TableHead>
        <TableBody>
          <TableRow>
            <TableCell>Data Type</TableCell>
            {periods.map((currentValue, index) => (
              <TableCell key={`data-type-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.dataType`}
                  error={!!errors.input?.periods?.[index]?.dataType}
                  errorMessage={errors.input?.periods?.[index]?.dataType?.message}
                  renderField={(error) => (
                    <Controller
                      control={control}
                      name={`input.periods.${index}.dataType`}
                      render={({ field: { ref, onChange, value, ...field } }) => (
                        <Autocomplete
                          id={`input.periods.${index}.dataType`}
                          onChange={(_, data) => {
                            if (
                              data === CalculatorsFinancialScorecardsEnumsDataType.Annualised ||
                              data === CalculatorsFinancialScorecardsEnumsDataType.Finalised
                            ) {
                              setValue(`input.periods.${index}.numberOfMonths`, '12');
                            }

                            onChange(data);
                          }}
                          value={currentValue?.dataType ?? value ?? null}
                          options={Object.values(CalculatorsFinancialScorecardsEnumsDataType).filter(
                            (type) => type !== CalculatorsFinancialScorecardsEnumsDataType.Annualised
                          )}
                          disableClearable
                          renderInput={(params) => <TextField {...params} error={error} {...field} inputRef={ref} />}
                        />
                      )}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Number of Months</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`number-of-months-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                {value?.dataType === CalculatorsFinancialScorecardsEnumsDataType.Interim ? (
                  <Stack direction={'row'} spacing={2} justifyContent={'center'}>
                    <FieldWrapper
                      fieldId={`input.periods.${index}.numberOfMonths`}
                      error={!!errors.input?.periods?.[index]?.numberOfMonths}
                      errorMessage={errors.input?.periods?.[index]?.numberOfMonths?.message}
                      renderField={(error) => (
                        <MaskedNumberField
                          control={control}
                          id={`input.periods.${index}.numberOfMonths`}
                          name={`input.periods.${index}.numberOfMonths`}
                          value={value.numberOfMonths}
                          error={error}
                          maxValue={12}
                          minValue={1}
                          disabled={[
                            CalculatorsFinancialScorecardsEnumsDataType.Annualised,
                            CalculatorsFinancialScorecardsEnumsDataType.Finalised,
                          ].includes(
                            getValues(`input.periods.${index}.dataType`) as Extract<
                              TypeOfCalculatorsFinancialScorecardsEnumsDataType,
                              'Finalised' | 'Annualised'
                            >
                          )}
                        />
                      )}
                      disableHelperText
                    />
                    <Stack justifyContent="center">
                      <Button
                        variant="light"
                        onClick={() => handleAnnualiseDataDrawerOpen(index)}
                        fullWidth
                        sx={{ maxWidth: 256 }}
                      >
                        Annualise
                      </Button>
                    </Stack>
                  </Stack>
                ) : (
                  <FieldWrapper
                    fieldId={`input.periods.${index}.numberOfMonths`}
                    error={!!errors.input?.periods?.[index]?.numberOfMonths}
                    errorMessage={errors.input?.periods?.[index]?.numberOfMonths?.message}
                    renderField={(error) => (
                      <MaskedNumberField
                        control={control}
                        id={`input.periods.${index}.numberOfMonths`}
                        name={`input.periods.${index}.numberOfMonths`}
                        value={value.numberOfMonths}
                        error={error}
                        maxValue={12}
                        minValue={1}
                        disabled={[
                          CalculatorsFinancialScorecardsEnumsDataType.Annualised,
                          CalculatorsFinancialScorecardsEnumsDataType.Finalised,
                        ].includes(
                          getValues(`input.periods.${index}.dataType`) as Extract<
                            TypeOfCalculatorsFinancialScorecardsEnumsDataType,
                            'Finalised' | 'Annualised'
                          >
                        )}
                      />
                    )}
                    disableHelperText
                  />
                )}
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell colSpan={periods?.length + 1}>
              <Typography variant="body2" paddingTop={2}>
                Profit and Loss
              </Typography>
            </TableCell>
          </TableRow>
          <TableRow>
            <TableCell>Operating Revenue</TableCell>
            {periods.map((value, index) => {
              return (
                <TableCell key={`operating-revenue-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                  <FieldWrapper
                    fieldId={`input.periods.${index}.operatingRevenue`}
                    error={!!errors.input?.periods?.[index]?.operatingRevenue}
                    errorMessage={errors.input?.periods?.[index]?.operatingRevenue?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`input.periods.${index}.operatingRevenue`}
                        name={`input.periods.${index}.operatingRevenue`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                        value={value.operatingRevenue}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
              );
            })}
          </TableRow>
          <TableRow>
            <TableCell>Cost of Goods Sold</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`cost-of-goods-sold-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.costOfGoodsSold`}
                  error={!!errors.input?.periods?.[index]?.costOfGoodsSold}
                  errorMessage={errors.input?.periods?.[index]?.costOfGoodsSold?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.costOfGoodsSold`}
                      name={`input.periods.${index}.costOfGoodsSold`}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                      value={value.costOfGoodsSold}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Gross Profit (Margin)</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`gross-profit-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <Typography align="right">
                  {formatCurrency(scorecardData?.periods?.[index]?.grossProfit.value, 0) || formatCurrency(0, 0)} (
                  {scorecardData?.periods?.[index]?.grossMargin ?? 0}%)
                </Typography>
              </TableCell>
            ))}
          </TableRow>
          <TableRow sx={{ '& > .MuiTableCell-root': { borderBottom: 'none' } }}>
            <TableCell>
              <Typography variant="body2">Net Profit Before Tax</Typography>
            </TableCell>
            {periods.map((_, index) => (
              <TableCell key={`net-profit-before-tax-${index}`}>
                <CurrencyField
                  control={control}
                  name={`input.periods.${index}.netProfitBeforeTax`}
                  value={scorecardData?.periods?.[index]?.netProfitBeforeTax.currency || null}
                  placeholder="0"
                  decimalScale={0}
                  allowNegative={true}
                  fullWidth
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell colSpan={periods?.length + 1}>
              <Typography variant="body2" paddingTop={2}>
                Normalisation Adjustments
              </Typography>
            </TableCell>
          </TableRow>
          <TableRow>
            <TableCell>Tax Paid</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`tax-paid-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.taxPaid`}
                  error={!!errors.input?.periods?.[index]?.taxPaid}
                  errorMessage={errors.input?.periods?.[index]?.taxPaid?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.taxPaid`}
                      name={`input.periods.${index}.taxPaid`}
                      value={value.taxPaid}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Net Profit After Tax</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`net-profit-after-tax-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <Typography align="right">
                  {formatCurrency(scorecardData?.periods?.[index]?.netProfitAfterTax.value, 0) || formatCurrency(0, 0)}
                </Typography>
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Interest Paid</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`interest-paid-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.interestPaid`}
                  error={!!errors.input?.periods?.[index]?.interestPaid}
                  errorMessage={errors.input?.periods?.[index]?.interestPaid?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.interestPaid`}
                      name={`input.periods.${index}.interestPaid`}
                      value={value.interestPaid}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Depreciation</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`depreciation-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.depreciationAmount`}
                  error={!!errors.input?.periods?.[index]?.depreciationAmount}
                  errorMessage={errors.input?.periods?.[index]?.depreciationAmount?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.depreciationAmount`}
                      name={`input.periods.${index}.depreciationAmount`}
                      value={value.depreciationAmount}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Amortisation</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`amortisation-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.amortisation`}
                  error={!!errors.input?.periods?.[index]?.amortisationAmount}
                  errorMessage={errors.input?.periods?.[index]?.amortisationAmount?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.amortisationAmount`}
                      name={`input.periods.${index}.amortisationAmount`}
                      value={value.amortisationAmount}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Total Income/(Expense) Adjustments*</TableCell>
            {periods.map((_, index) => (
              <TableCell
                key={`total-income-expense-adjustments-${index}`}
                data-testid={`period-total-income-adjustment-cell-${index}`}
                width={DEFAULT_COLUMN_WIDTH}
                align={'right'}
              >
                {formatCurrency(scorecardData?.periods?.[index]?.totalIncomeExpenseAdjustments?.value ?? 0, 0)}
              </TableCell>
            ))}
          </TableRow>

          {collectedIncomeExpenseAdjustments.map((incomeAdjustment, index) => (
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
                <Box paddingLeft={3}>{incomeAdjustment.description}</Box>
              </TableCell>
              {scorecardData?.periods.map((period, periodIndex) => (
                <TableCell
                  key={period.year}
                  width={DEFAULT_COLUMN_WIDTH}
                  align={'right'}
                  data-testid={`income-adjustment-row-${index}-period-adjustment-cell-${periodIndex}`}
                >
                  {formatCurrency(
                    period.incomeExpenseAdjustments?.find(
                      (periodAdjustment) => periodAdjustment.id === incomeAdjustment.id
                    )?.amount?.value ?? 0,
                    0
                  )}
                </TableCell>
              ))}
            </TableRow>
          ))}

          <TableRow
            sx={(theme) => ({
              backgroundColor: theme.palette.grey[50],
              '&:hover': {
                background: `${theme.palette.grey[50]} !important`,
              },
              cursor: 'auto',
            })}
          >
            <TableCell colSpan={1 + periods.length}>
              <Stack direction={'row'} justifyContent={'flex-end'}>
                <Button startIcon={<EditOutlined />} variant={'contained'} color={'info'} onClick={open} size={'small'}>
                  Adjustments
                </Button>
              </Stack>
            </TableCell>
          </TableRow>

          <TableRow>
            <TableCell>EBITDA</TableCell>
            {periods.map((_, index) => (
              <TableCell
                key={`net-profit-after-tax-${index}`}
                width={DEFAULT_COLUMN_WIDTH}
                data-testid={`period-ebitda-cell-${index}`}
              >
                <Typography align="right">
                  {formatCurrency(scorecardData?.periods?.[index]?.ebitda.value, 0) || formatCurrency(0, 0)}
                </Typography>
              </TableCell>
            ))}
          </TableRow>

          <TableRow>
            <TableCell>Owners' Salary Adjustments</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`owners-salary-adjustments-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.ownersSalaryAdjustments`}
                  error={!!errors.input?.periods?.[index]?.ownersSalaryAdjustments}
                  errorMessage={errors.input?.periods?.[index]?.ownersSalaryAdjustments?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.ownersSalaryAdjustments`}
                      name={`input.periods.${index}.ownersSalaryAdjustments`}
                      value={value.ownersSalaryAdjustments}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Dividends</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`dividends-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.dividends`}
                  error={!!errors.input?.periods?.[index]?.dividends}
                  errorMessage={errors.input?.periods?.[index]?.dividends?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.dividends`}
                      name={`input.periods.${index}.dividends`}
                      value={value.dividends}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell colSpan={periods?.length + 1}>
              <Typography variant="body2" paddingTop={2}>
                Balance Sheet
              </Typography>
            </TableCell>
          </TableRow>
          <TableRow>
            <TableCell>Number of Months</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`number-of-months-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <Typography align="right">{scorecardData?.periods?.[index]?.numberOfMonths || '-'}</Typography>
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>
              <Typography variant="body2">Total Assets</Typography>
            </TableCell>
            {periods.map((value, index) => (
              <TableCell key={`total-assets-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.balanceSheet.totalAssets`}
                  error={!!errors.input?.periods?.[index]?.balanceSheet?.totalAssets}
                  errorMessage={errors.input?.periods?.[index]?.balanceSheet?.totalAssets?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.totalAssets`}
                      name={`input.periods.${index}.balanceSheet.totalAssets`}
                      value={value.balanceSheet.totalAssets}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Cash</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`cash-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.balanceSheet.cash`}
                  error={!!errors.input?.periods?.[index]?.balanceSheet?.cash}
                  errorMessage={errors.input?.periods?.[index]?.balanceSheet?.cash?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.cash`}
                      name={`input.periods.${index}.balanceSheet.cash`}
                      value={value.balanceSheet.cash}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Accounts Receivable</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`accounts-receivable-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.accountsReceivable`}
                  error={!!errors.input?.periods?.[index]?.balanceSheet?.accountsReceivable}
                  errorMessage={errors.input?.periods?.[index]?.balanceSheet?.accountsReceivable?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.accountsReceivable`}
                      name={`input.periods.${index}.balanceSheet.accountsReceivable`}
                      value={value.balanceSheet.accountsReceivable}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Inventory</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`inventory-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.inventory`}
                  error={!!errors.input?.periods?.[index]?.balanceSheet?.inventory}
                  errorMessage={errors.input?.periods?.[index]?.balanceSheet?.inventory?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.inventory`}
                      name={`input.periods.${index}.balanceSheet.inventory`}
                      value={value.balanceSheet.inventory}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Fixed Assets</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`fixed-assets-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.balanceSheet.fixedAssets`}
                  error={!!errors.input?.periods?.[index]?.balanceSheet?.fixedAssets}
                  errorMessage={errors.input?.periods?.[index]?.balanceSheet?.fixedAssets?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.fixedAssets`}
                      name={`input.periods.${index}.balanceSheet.fixedAssets`}
                      value={value.balanceSheet.fixedAssets}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Total Current Assets</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`total-current-assets-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.balanceSheet.totalCurrentAssets`}
                  error={!!errors.input?.periods?.[index]?.balanceSheet?.totalCurrentAssets}
                  errorMessage={errors.input?.periods?.[index]?.balanceSheet?.totalCurrentAssets?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.totalCurrentAssets`}
                      name={`input.periods.${index}.balanceSheet.totalCurrentAssets`}
                      value={value.balanceSheet.totalCurrentAssets}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>
              <Typography variant="body2">Total Liabilities</Typography>
            </TableCell>
            {periods.map((value, index) => (
              <TableCell key={`total-liabilities-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.totalLiabilities`}
                  error={!!errors.input?.periods?.[index]?.balanceSheet?.totalLiabilities}
                  errorMessage={errors.input?.periods?.[index]?.balanceSheet?.totalLiabilities?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.totalLiabilities`}
                      name={`input.periods.${index}.balanceSheet.totalLiabilities`}
                      value={value.balanceSheet.totalLiabilities}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Accounts Payable</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`accounts-payable-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.balanceSheet.accountsPayable`}
                  error={!!errors.input?.periods?.[index]?.balanceSheet?.accountsPayable}
                  errorMessage={errors.input?.periods?.[index]?.balanceSheet?.accountsPayable?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.accountsPayable`}
                      name={`input.periods.${index}.balanceSheet.accountsPayable`}
                      value={value.balanceSheet.accountsPayable}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow sx={{ '& > MuiTableCell-root': { borderBottom: 'none' } }}>
            <TableCell>Total Current Liabilities</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`total-current-liabilities-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.totalCurrentLiabilisites`}
                  error={!!errors.input?.periods?.[index]?.balanceSheet?.totalCurrentLiabilities}
                  errorMessage={errors.input?.periods?.[index]?.balanceSheet?.totalCurrentLiabilities?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.totalCurrentLiabilities`}
                      name={`input.periods.${index}.balanceSheet.totalCurrentLiabilities`}
                      value={value.balanceSheet.totalCurrentLiabilities}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell colSpan={periods?.length + 1}>
              <Typography variant="body2" paddingTop={2}>
                Lending (Included in Total Liabilities)
              </Typography>
            </TableCell>
          </TableRow>
          <TableRow>
            <TableCell>Loans - Current</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`loans-current-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.balanceSheet.loansCurrent`}
                  error={!!errors.input?.periods?.[index]?.lending?.currentLoans}
                  errorMessage={errors.input?.periods?.[index]?.lending?.currentLoans?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.lending.currentLoans`}
                      name={`input.periods.${index}.lending.currentLoans`}
                      value={value.lending.currentLoans}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Loans - Non Current</TableCell>
            {periods.map((value, index) => (
              <TableCell key={`loans-current-non-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`input.periods.${index}.balanceSheet.loansNonCurrent`}
                  error={!!errors.input?.periods?.[index]?.lending?.nonCurrentLoans}
                  errorMessage={errors.input?.periods?.[index]?.lending?.nonCurrentLoans?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`input.periods.${index}.balanceSheet.loansNonCurrent`}
                      name={`input.periods.${index}.lending.nonCurrentLoans`}
                      value={value.lending.nonCurrentLoans}
                      decimalScale={0}
                      placeholder="0"
                      allowNegative={true}
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow
            sx={{
              ...(periods.some(
                (period) => period.dataType !== CalculatorsFinancialScorecardsEnumsDataType.Annualised
              ) && {
                '& > .MuiTableCell-root': { borderBottom: 'none' },
              }),
            }}
          >
            <TableCell>Total Existing Lending</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`total-existing-lending-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <Typography align="right">
                  {formatCurrency(scorecardData?.periods?.[index]?.lending?.totalExistingLending?.value, 0) ||
                    formatCurrency(0, 0)}
                </Typography>
              </TableCell>
            ))}
          </TableRow>
          {periods.some((period) => period.dataType === CalculatorsFinancialScorecardsEnumsDataType.Annualised) && (
            <TableRow>
              <TableCell>Annualisation Comments</TableCell>
              {periods.map((period, index) =>
                period.dataType === CalculatorsFinancialScorecardsEnumsDataType.Annualised ? (
                  <TableCell key={`total-existing-lending-${index}`} width={DEFAULT_COLUMN_WIDTH} align="right">
                    <Button variant="light" onClick={() => handleCommentsOpen(index)} fullWidth sx={{ maxWidth: 256 }}>
                      Comments
                    </Button>
                  </TableCell>
                ) : (
                  <TableCell key={`total-existing-lending-${index}`}></TableCell>
                )
              )}
            </TableRow>
          )}
        </TableBody>
      </Table>

      <AnnualisedDataCommentsDrawer
        isOpen={isCommentsOpen}
        onClose={closeComments}
        currentPeriodIndex={currentPeriodIndex}
      />

      <AnnualiseDataDrawer
        isOpen={isAnnualiseDataOpen}
        onClose={handleAnnualiseDataDrawerClose}
        currentPeriodIndex={currentPeriodIndex}
        scorecardData={scorecardData}
        currentFormState={currentFormState}
      />

      <IncomeAdjustmentDrawer
        onCancel={handleSaveIncomeAdjustments}
        onDelete={handleDeleteIncomeExpense}
        incomeAdjustments={mapIncomeAdjustments(collectedIncomeExpenseAdjustments)}
        periods={periods.map((period) => ({ year: period.year }))}
      />
    </>
  );
};
