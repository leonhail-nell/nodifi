import { AnnualisedDataCommentsFields, BaseDrawer, CurrencyField, FieldWrapper, LayoutGrid } from '@/components';
import { useDebounce } from '@/hooks';
import { useFinancialScorecard } from '@/hooks/FinancialScorecard/useFinancialScorecard';
import { formatCurrency } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { RestoreOutlined } from '@mui/icons-material';
import { Button, Stack, Table, TableBody, TableCell, TableHead, TableRow, TextField, Typography } from '@mui/material';
import { useEffect, useState } from 'react';
import { useForm, useFormContext } from 'react-hook-form';
import { FinancialScorecardFormSchemaType, PeriodFormSchemaType, periodFormSchema } from './FinancialScorecard.schema';

export interface AnnualisedDataDrawerProps {
  isOpen: boolean;
  onClose: () => void;
  currentPeriodIndex: number;
}

const defaultPeriodData = {
  numberOfMonths: '12',
  operatingRevenue: undefined,
  costOfGoodsSold: undefined,
  netProfitBeforeTax: undefined,
  taxPaid: undefined,
  interestPaid: undefined,
  depreciationAmount: undefined,
  totalIncomeExpenseAdjustments: undefined,
  ownersSalaryAdjustments: undefined,
  dividends: undefined,
};

export const AnnualiseDataDrawer = ({ isOpen, onClose, currentPeriodIndex }: AnnualisedDataDrawerProps) => {
  const [formState] = useState<FinancialScorecardFormSchemaType>();

  const debouncedFormState = useDebounce(formState, 100);

  const methods = useForm<PeriodFormSchemaType>({
    resolver: zodResolver(periodFormSchema),
    defaultValues: defaultPeriodData,
  });

  const {
    register: annualiseRegister,
    watch,
    control: annualiseControl,
    handleSubmit,
    formState: { errors: annualiseErrors, dirtyFields },
    resetField,
  } = methods;

  const {
    control,
    register,
    formState: { errors },
    setValue,
    getValues,
  } = useFormContext<FinancialScorecardFormSchemaType>();

  const { data: scorecardData } = useFinancialScorecard(debouncedFormState);

  useEffect(() => {
    const formWatch = watch(() => {
      handleSubmit((values) => {
        setValue(`periods.${currentPeriodIndex}`, { ...getValues(`periods.${currentPeriodIndex}`), ...values });
      });
    });

    return () => formWatch.unsubscribe();
  }, [watch, handleSubmit, setValue, getValues, currentPeriodIndex]);

  return (
    <BaseDrawer
      data-test-id={'annualised-data-drawer'}
      open={isOpen}
      title="Annualise Data"
      onClose={onClose}
      primaryAction={{
        text: 'Save Annualised Data',
        onClick: () => {
          // TODO: Implement save annualised data
          onClose();
        },
      }}
      PaperProps={{ sx: { width: '80%' } }}
    >
      <Stack spacing={2}>
        <LayoutGrid spacing={2} breakPoints={{ xs: 12, md: 6 }}>
          <Table
            data-testid="financial-scorecard-table"
            stickyHeader
            sx={{ '& .MuiTableRow-root': { '&:hover': { background: 'transparent' } } }}
          >
            <TableHead>
              <TableRow>
                <TableCell></TableCell>
                <TableCell key={`interim-amount`} width={180} align={'right'}>
                  Interim Amount
                </TableCell>
                <TableCell key={`annualised-amount`} width={180} align={'right'}>
                  Annualised Amount
                </TableCell>
                <TableCell width={40}></TableCell>
              </TableRow>
            </TableHead>
            <TableBody>
              <TableRow>
                <TableCell>Number of Months</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.numberOfMonths`}
                    error={!!errors.periods?.[currentPeriodIndex]?.numberOfMonths}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.numberOfMonths?.message}
                    renderField={(error) => (
                      <TextField
                        id={`periods.${currentPeriodIndex}.numberOfMonths`}
                        error={error}
                        {...register(`periods.${currentPeriodIndex}.numberOfMonths`)}
                        inputProps={{ sx: { textAlign: 'right' } }}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`numberOfMonths`}
                    error={!!annualiseErrors.numberOfMonths}
                    errorMessage={annualiseErrors.numberOfMonths?.message}
                    renderField={(error) => (
                      <TextField
                        id={`numberOfMonths`}
                        error={error}
                        {...annualiseRegister(`numberOfMonths`)}
                        inputProps={{ sx: { textAlign: 'right' } }}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell></TableCell>
              </TableRow>
              <TableRow>
                <TableCell colSpan={4}>
                  <Typography variant="body2" paddingTop={2}>
                    Profit and Loss
                  </Typography>
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Operating Revenue</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.operatingRevenue`}
                    error={!!errors.periods?.[currentPeriodIndex]?.operatingRevenue}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.operatingRevenue?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.operatingRevenue`}
                        name={`periods.${currentPeriodIndex}.operatingRevenue`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`operatingRevenue`}
                    error={!!annualiseErrors.operatingRevenue}
                    errorMessage={annualiseErrors.operatingRevenue?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={annualiseControl}
                        id={`operatingRevenue`}
                        name={`operatingRevenue`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={40}>
                  {dirtyFields.operatingRevenue && (
                    <Button onClick={() => resetField('operatingRevenue')}>
                      <RestoreOutlined />
                    </Button>
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Cost of Goods Sold</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.costOfGoodsSold`}
                    error={!!errors.periods?.[currentPeriodIndex]?.costOfGoodsSold}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.costOfGoodsSold?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.costOfGoodsSold`}
                        name={`periods.${currentPeriodIndex}.costOfGoodsSold`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`costOfGoodsSold`}
                    error={!!annualiseErrors.costOfGoodsSold}
                    errorMessage={annualiseErrors.costOfGoodsSold?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={annualiseControl}
                        id={`costOfGoodsSold`}
                        name={`costOfGoodsSold`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={40}>
                  {dirtyFields.costOfGoodsSold && (
                    <Button onClick={() => resetField('costOfGoodsSold')}>
                      <RestoreOutlined />
                    </Button>
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Gross Margin</TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {scorecardData?.periods?.[currentPeriodIndex]?.grossMargin.currency || formatCurrency(0)}
                  </Typography>
                </TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {scorecardData?.periods?.[currentPeriodIndex]?.grossMargin.currency || formatCurrency(0)}
                  </Typography>
                </TableCell>
                <TableCell width={40}></TableCell>
              </TableRow>
              <TableRow sx={{ '& > .MuiTableCell-root': { borderBottom: 'none' } }}>
                <TableCell>
                  <Typography variant="body2">Net Profit Before Tax</Typography>
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.netProfitBeforeTax`}
                    error={!!errors.periods?.[currentPeriodIndex]?.netProfitBeforeTax}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.netProfitBeforeTax?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.netProfitBeforeTax`}
                        name={`periods.${currentPeriodIndex}.netProfitBeforeTax`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        disabled
                      />
                    )}
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`netProfitBeforeTax`}
                    error={!!annualiseErrors.netProfitBeforeTax}
                    errorMessage={annualiseErrors.netProfitBeforeTax?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={annualiseControl}
                        id={`netProfitBeforeTax`}
                        name={`netProfitBeforeTax`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                  />
                </TableCell>
                <TableCell width={40}>
                  {dirtyFields.netProfitBeforeTax && (
                    <Button onClick={() => resetField('netProfitBeforeTax')}>
                      <RestoreOutlined />
                    </Button>
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell colSpan={4}>
                  <Typography variant="body2" paddingTop={2}>
                    Normalisation Adjustments
                  </Typography>
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Tax Paid</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.taxPaid`}
                    error={!!errors.periods?.[currentPeriodIndex]?.taxPaid}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.taxPaid?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.taxPaid`}
                        name={`periods.${currentPeriodIndex}.taxPaid`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`taxPaid`}
                    error={!!annualiseErrors.taxPaid}
                    errorMessage={annualiseErrors.taxPaid?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={annualiseControl}
                        id={`taxPaid`}
                        name={`taxPaid`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {dirtyFields.taxPaid && (
                    <Button onClick={() => resetField('taxPaid')}>
                      <RestoreOutlined />
                    </Button>
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Net Profit After Tax</TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {scorecardData?.periods?.[currentPeriodIndex]?.netProfitAfterTax.currency || formatCurrency(0)}
                  </Typography>
                </TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {scorecardData?.periods?.[currentPeriodIndex]?.netProfitAfterTax.currency || formatCurrency(0)}
                  </Typography>
                </TableCell>
                <TableCell></TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Interest Paid</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.interestPaid`}
                    error={!!errors.periods?.[currentPeriodIndex]?.interestPaid}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.interestPaid?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.interestPaid`}
                        name={`periods.${currentPeriodIndex}.interestPaid`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`interestPaid`}
                    error={!!annualiseErrors.interestPaid}
                    errorMessage={annualiseErrors.interestPaid?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={annualiseControl}
                        id={`interestPaid`}
                        name={`interestPaid`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {dirtyFields.interestPaid && (
                    <Button onClick={() => resetField('interestPaid')}>
                      <RestoreOutlined />
                    </Button>
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Depreciation & Amortisation</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.depreciationAmount`}
                    error={!!errors.periods?.[currentPeriodIndex]?.depreciationAmount}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.depreciationAmount?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.depreciationAmount`}
                        name={`periods.${currentPeriodIndex}.depreciationAmount`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`depreciationAmount`}
                    error={!!annualiseErrors.depreciationAmount}
                    errorMessage={annualiseErrors.depreciationAmount?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={annualiseControl}
                        id={`depreciationAmount`}
                        name={`depreciationAmount`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {dirtyFields.depreciationAmount && (
                    <Button onClick={() => resetField('depreciationAmount')}>
                      <RestoreOutlined />
                    </Button>
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Total Income/Expense Adjustments</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.totalIncomeExpenseAdjustments`}
                    error={!!errors.periods?.[currentPeriodIndex]?.totalIncomeExpenseAdjustments}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.totalIncomeExpenseAdjustments?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.totalIncomeExpenseAdjustments`}
                        name={`periods.${currentPeriodIndex}.totalIncomeExpenseAdjustments`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`totalIncomeExpenseAdjustments`}
                    error={!!annualiseErrors.totalIncomeExpenseAdjustments}
                    errorMessage={annualiseErrors.totalIncomeExpenseAdjustments?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={annualiseControl}
                        id={`totalIncomeExpenseAdjustments`}
                        name={`totalIncomeExpenseAdjustments`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {dirtyFields.totalIncomeExpenseAdjustments && (
                    <Button onClick={() => resetField('totalIncomeExpenseAdjustments')}>
                      <RestoreOutlined />
                    </Button>
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Owners' Salary Adjustments</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.ownersSalaryAdjustments`}
                    error={!!errors.periods?.[currentPeriodIndex]?.ownersSalaryAdjustments}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.ownersSalaryAdjustments?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.ownersSalaryAdjustments`}
                        name={`periods.${currentPeriodIndex}.ownersSalaryAdjustments`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`ownersSalaryAdjustments`}
                    error={!!annualiseErrors.ownersSalaryAdjustments}
                    errorMessage={annualiseErrors.ownersSalaryAdjustments?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={annualiseControl}
                        id={`ownersSalaryAdjustments`}
                        name={`ownersSalaryAdjustments`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {dirtyFields.ownersSalaryAdjustments && (
                    <Button onClick={() => resetField('ownersSalaryAdjustments')}>
                      <RestoreOutlined />
                    </Button>
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Dividends</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.dividends`}
                    error={!!errors.periods?.[currentPeriodIndex]?.dividends}
                    errorMessage={errors.periods?.[currentPeriodIndex]?.dividends?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.dividends`}
                        name={`periods.${currentPeriodIndex}.dividends`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`dividends`}
                    error={!!annualiseErrors.dividends}
                    errorMessage={annualiseErrors.dividends?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={annualiseControl}
                        id={`dividends`}
                        name={`dividends`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {dirtyFields.dividends && (
                    <Button onClick={() => resetField('dividends')}>
                      <RestoreOutlined />
                    </Button>
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>EBITDAO</TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {scorecardData?.periods?.[currentPeriodIndex]?.ebitdao.currency || formatCurrency(0)}
                  </Typography>
                </TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {scorecardData?.periods?.[currentPeriodIndex]?.ebitdao.currency || formatCurrency(0)}
                  </Typography>
                </TableCell>
                <TableCell></TableCell>
              </TableRow>
            </TableBody>
          </Table>
          <Stack spacing={2}>
            <Typography variant="h3">P&L Annualisation Commentary</Typography>
            <AnnualisedDataCommentsFields currentPeriodIndex={currentPeriodIndex} />
          </Stack>
        </LayoutGrid>
      </Stack>
    </BaseDrawer>
  );
};
