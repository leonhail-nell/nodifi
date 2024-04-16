import { AnnualiseDataDrawer, AnnualisedDataCommentsDrawer, CurrencyField, FieldWrapper } from '@/components';
import { DEFAULT_COLUMN_WIDTH, Modal } from '@/constants';
import { useModal } from '@/hooks';
import { ScorecardData } from '@/types';
import { CalculatorsFinancialScorecardEnumsDataType } from '@/types/enums';
import { formatCurrency } from '@/utils';
import {
  Autocomplete,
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
import { useCallback, useState } from 'react';
import { Controller, useFormContext } from 'react-hook-form';
import { FinancialScorecardFormSchemaType } from './FinancialScorecard.schema';

export interface FinancialScorecardTableProps {
  scorecardData?: ScorecardData;
}

export const FinancialScorecardTable = ({ scorecardData }: FinancialScorecardTableProps) => {
  const [currentPeriodIndex, setCurrentPeriodIndex] = useState<number>(0);

  const {
    watch,
    control,
    register,
    getValues,
    setValue,
    formState: { errors },
  } = useFormContext<FinancialScorecardFormSchemaType>();

  const [setCommentsOpen, closeComments, isCommentsOpen] = useModal(Modal.FinancialScorecardComments);
  const [setAnnualiseDataOpen, closeAnnualiseData, isAnnualiseDataOpen] = useModal(
    Modal.FinancialScorecardAnnualiseData
  );

  const periods = getValues('periods');

  const allPeriods = watch('periods');

  const handleAnnualiseDataDrawerOpen = useCallback(
    (index: number) => {
      setCurrentPeriodIndex(index);
      setAnnualiseDataOpen();
    },
    [setAnnualiseDataOpen]
  );

  const handleCommentsOpen = useCallback(
    (index: number) => {
      setCurrentPeriodIndex(index);
      setCommentsOpen();
    },
    [setCommentsOpen]
  );

  const handleAnnualiseDataDrawerClose = useCallback(() => {
    closeAnnualiseData();
  }, [closeAnnualiseData]);

  return (
    <>
      <Table
        data-testid="financial-scorecard-table"
        stickyHeader
        sx={{ '& .MuiTableRow-root': { '&:hover': { background: 'transparent' } } }}
      >
        <TableHead>
          <TableRow>
            <TableCell></TableCell>
            {!!periods.length &&
              periods.map((period, index) => (
                <TableCell key={`period-${index}`} width={DEFAULT_COLUMN_WIDTH} align={'right'}>
                  {period.year}
                </TableCell>
              ))}
          </TableRow>
        </TableHead>
        <TableBody>
          <TableRow>
            <TableCell>Data Type</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`data-type-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.dataType`}
                  error={!!errors.periods?.[index]?.dataType}
                  errorMessage={errors.periods?.[index]?.dataType?.message}
                  renderField={(error) => (
                    <Controller
                      control={control}
                      name={`periods.${index}.dataType`}
                      render={({ field: { ref, onChange, value, ...field } }) => (
                        <Autocomplete
                          id={`periods.${index}.dataType`}
                          onChange={(_, data) => {
                            if (data === CalculatorsFinancialScorecardEnumsDataType.Interim) {
                              setValue(`periods.${index}.numberOfMonths`, '6');
                            }

                            if (data === CalculatorsFinancialScorecardEnumsDataType.Annualised) {
                              setValue(`periods.${index}.numberOfMonths`, '12');
                            }

                            onChange(data);
                          }}
                          value={value ?? null}
                          options={Object.values(CalculatorsFinancialScorecardEnumsDataType)}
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
            {periods.map((_, index) => (
              <TableCell key={`number-of-months-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                {allPeriods?.[index]?.dataType === CalculatorsFinancialScorecardEnumsDataType.Interim ? (
                  <Stack direction={'row'} spacing={2} justifyContent={'center'}>
                    <FieldWrapper
                      fieldId={`periods.${index}.numberOfMonths`}
                      error={!!errors.periods?.[index]?.numberOfMonths}
                      errorMessage={errors.periods?.[index]?.numberOfMonths?.message}
                      renderField={(error) => (
                        <TextField
                          id={`periods.${index}.numberOfMonths`}
                          error={error}
                          {...register(`periods.${index}.numberOfMonths`)}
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
                    fieldId={`periods.${index}.numberOfMonths`}
                    error={!!errors.periods?.[index]?.numberOfMonths}
                    errorMessage={errors.periods?.[index]?.numberOfMonths?.message}
                    renderField={(error) => (
                      <TextField
                        id={`periods.${index}.numberOfMonths`}
                        error={error}
                        {...register(`periods.${index}.numberOfMonths`)}
                        disabled={
                          getValues(`periods.${index}.dataType`) ===
                          CalculatorsFinancialScorecardEnumsDataType.Annualised
                        }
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
            {periods.map((_, index) => (
              <TableCell key={`operating-revenue-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.operatingRevenue`}
                  error={!!errors.periods?.[index]?.operatingRevenue}
                  errorMessage={errors.periods?.[index]?.operatingRevenue?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.operatingRevenue`}
                      name={`periods.${index}.operatingRevenue`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Cost of Goods Sold</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`cost-of-goods-sold-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.costOfGoodsSold`}
                  error={!!errors.periods?.[index]?.costOfGoodsSold}
                  errorMessage={errors.periods?.[index]?.costOfGoodsSold?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.costOfGoodsSold`}
                      name={`periods.${index}.costOfGoodsSold`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Gross Margin</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`gross-margin-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <Typography align="right">
                  {scorecardData?.periods?.[index]?.grossMargin.currency || formatCurrency(0)}
                </Typography>
              </TableCell>
            ))}
          </TableRow>
          <TableRow sx={{ '& > .MuiTableCell-root': { borderBottom: 'none' } }}>
            <TableCell>
              <Typography variant="body2">Net Profit Before Tax</Typography>
            </TableCell>
            {periods.map((_, index) => (
              <TableCell>
                <CurrencyField
                  control={control}
                  name={`periods.${index}.netProfitBeforeTax`}
                  value={scorecardData?.periods?.[index]?.netProfitBeforeTax.currency || null}
                  placeholder="0"
                  decimalScale={0}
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
            {periods.map((_, index) => (
              <TableCell key={`tax-paid-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.taxPaid`}
                  error={!!errors.periods?.[index]?.taxPaid}
                  errorMessage={errors.periods?.[index]?.taxPaid?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.taxPaid`}
                      name={`periods.${index}.taxPaid`}
                      decimalScale={0}
                      placeholder="0"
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
                  {scorecardData?.periods?.[index]?.netProfitAfterTax.currency || formatCurrency(0)}
                </Typography>
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Interest Paid</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`interest-paid-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.interestPaid`}
                  error={!!errors.periods?.[index]?.interestPaid}
                  errorMessage={errors.periods?.[index]?.interestPaid?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.interestPaid`}
                      name={`periods.${index}.interestPaid`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Depreciation & Amortisation</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`depreciation-and-amortisation-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.decpriciationAmount`}
                  error={!!errors.periods?.[index]?.depreciationAmount}
                  errorMessage={errors.periods?.[index]?.depreciationAmount?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.depreciationAmount`}
                      name={`periods.${index}.depreciationAmount`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Total Income/Expense Adjustments</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`total-income-expense-adjustments-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.totalIncomeExpenseAdjustments`}
                  error={!!errors.periods?.[index]?.totalIncomeExpenseAdjustments}
                  errorMessage={errors.periods?.[index]?.totalIncomeExpenseAdjustments?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.totalIncomeExpenseAdjustments`}
                      name={`periods.${index}.totalIncomeExpenseAdjustments`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow>
            <TableCell>Owners' Salary Adjuements</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`owners-salary-adjustments-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.ownersSalaryAdjustments`}
                  error={!!errors.periods?.[index]?.ownersSalaryAdjustments}
                  errorMessage={errors.periods?.[index]?.ownersSalaryAdjustments?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.ownersSalaryAdjustments`}
                      name={`periods.${index}.ownersSalaryAdjustments`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`dividends-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.dividends`}
                  error={!!errors.periods?.[index]?.dividends}
                  errorMessage={errors.periods?.[index]?.dividends?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.dividends`}
                      name={`periods.${index}.dividends`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow sx={{ '& > .MuiTableCell-root': { borderBottom: 'none' } }}>
            <TableCell>EBITDAO</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`net-profit-after-tax-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <Typography align="right">
                  {scorecardData?.periods?.[index]?.ebitdao.currency || formatCurrency(0)}
                </Typography>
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
            {periods.map((_, index) => (
              <TableCell key={`total-assets-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.totalAssets`}
                  error={!!errors.periods?.[index]?.balanceSheet?.totalAssets}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.totalAssets?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.totalAssets`}
                      name={`periods.${index}.balanceSheet.totalAssets`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`cash-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.cash`}
                  error={!!errors.periods?.[index]?.balanceSheet?.cash}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.cash?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.cash`}
                      name={`periods.${index}.balanceSheet.cash`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`accounts-receivable-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.accountsReceivable`}
                  error={!!errors.periods?.[index]?.balanceSheet?.accountsReceivable}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.accountsReceivable?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.accountsReceivable`}
                      name={`periods.${index}.balanceSheet.accountsReceivable`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`accounts-receivable-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.accountsReceivable`}
                  error={!!errors.periods?.[index]?.balanceSheet?.accountsReceivable}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.accountsReceivable?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.accountsReceivable`}
                      name={`periods.${index}.balanceSheet.accountsReceivable`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`inventory-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.inventory`}
                  error={!!errors.periods?.[index]?.balanceSheet?.inventory}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.inventory?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.inventory`}
                      name={`periods.${index}.balanceSheet.inventory`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`fixed-assets-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.fixedAssets`}
                  error={!!errors.periods?.[index]?.balanceSheet?.fixedAssets}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.fixedAssets?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.fixedAssets`}
                      name={`periods.${index}.balanceSheet.fixedAssets`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`total-current-assets-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.totalCurrentAssets`}
                  error={!!errors.periods?.[index]?.balanceSheet?.totalCurrentAssets}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.totalCurrentAssets?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.totalCurrentAssets`}
                      name={`periods.${index}.balanceSheet.totalCurrentAssets`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`total-liabilities-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.totalLiabilities`}
                  error={!!errors.periods?.[index]?.balanceSheet?.totalLiabilities}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.totalLiabilities?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.totalLiabilities`}
                      name={`periods.${index}.balanceSheet.totalLiabilities`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`accounts-payable-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.accountsPayable`}
                  error={!!errors.periods?.[index]?.balanceSheet?.accountsPayable}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.accountsPayable?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.accountsPayable`}
                      name={`periods.${index}.balanceSheet.accountsPayable`}
                      decimalScale={0}
                      placeholder="0"
                      error={error}
                    />
                  )}
                  disableHelperText
                />
              </TableCell>
            ))}
          </TableRow>
          <TableRow sx={{ '& > MuiTableCell-root': { borderBottom: 'none' } }}>
            <TableCell>Total Current Liabiliites</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`total-current-liabilities-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.totalCurrentLiabilisites`}
                  error={!!errors.periods?.[index]?.balanceSheet?.totalCurrentLiabilities}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.totalCurrentLiabilities?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.totalCurrentLiabilities`}
                      name={`periods.${index}.balanceSheet.totalCurrentLiabilities`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`loans-current-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.loansCurrent`}
                  error={!!errors.periods?.[index]?.balanceSheet?.loansCurrent}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.loansCurrent?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.loansCurrent`}
                      name={`periods.${index}.balanceSheet.loansCurrent`}
                      decimalScale={0}
                      placeholder="0"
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
            {periods.map((_, index) => (
              <TableCell key={`loans-current-non-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <FieldWrapper
                  fieldId={`periods.${index}.balanceSheet.loansNonCurrent`}
                  error={!!errors.periods?.[index]?.balanceSheet?.loansNonCurrent}
                  errorMessage={errors.periods?.[index]?.balanceSheet?.loansNonCurrent?.message}
                  renderField={(error) => (
                    <CurrencyField
                      control={control}
                      id={`periods.${index}.balanceSheet.loansNonCurrent`}
                      name={`periods.${index}.balanceSheet.loansNonCurrent`}
                      decimalScale={0}
                      placeholder="0"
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
                (period) => period.dataType !== CalculatorsFinancialScorecardEnumsDataType.Annualised
              ) && {
                '& > .MuiTableCell-root': { borderBottom: 'none' },
              }),
            }}
          >
            <TableCell>Total Existing Lending</TableCell>
            {periods.map((_, index) => (
              <TableCell key={`total-existing-lending-${index}`} width={DEFAULT_COLUMN_WIDTH}>
                <Typography align="right">
                  {scorecardData?.periods?.[index]?.totalExistingLending.currency || formatCurrency(0)}
                </Typography>
              </TableCell>
            ))}
          </TableRow>
          {periods.some((period) => period.dataType === CalculatorsFinancialScorecardEnumsDataType.Annualised) && (
            <TableRow>
              <TableCell>Annualisation Comments</TableCell>
              {periods.map((period, index) =>
                period.dataType === CalculatorsFinancialScorecardEnumsDataType.Annualised ? (
                  <TableCell key={`total-existing-lending-${index}`} width={DEFAULT_COLUMN_WIDTH} align="right">
                    <Button
                      variant="contained"
                      onClick={() => handleCommentsOpen(index)}
                      fullWidth
                      sx={{ maxWidth: 256 }}
                    >
                      Comments
                    </Button>
                  </TableCell>
                ) : (
                  <TableCell></TableCell>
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
      />
    </>
  );
};
