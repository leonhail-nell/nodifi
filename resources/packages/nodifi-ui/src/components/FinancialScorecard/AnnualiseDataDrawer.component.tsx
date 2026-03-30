import RestoreOutlined from '@mui/icons-material/RestoreOutlined';
import {
  Box,
  IconButton,
  InputAdornment,
  Stack,
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableRow,
  TextField,
  Tooltip,
  Typography,
} from '@mui/material';
import { formatCurrency } from '@nodifi/utils';
import { debounce } from 'lodash';
import { Dispatch, SetStateAction, memo, useCallback, useEffect, useMemo, useState } from 'react';
import { useFormContext, useFormState } from 'react-hook-form';
import { NumericFormat } from 'react-number-format';
import { useAnnualiseFinancialScorecard, useDebounce } from '../../hooks';
import { FinancialScorecardFormSchemaType, PeriodFormSchemaType } from '../../schemas';
import { BaseDrawer } from '../common/BaseDrawer/BaseDrawer.component';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { FieldWrapper } from '../Forms/FieldWrapper/FieldWrapper.component';
import { AnnualisedDataCommentsFields } from './AnnualisedDataCommentsFields.component';

type ScorecardFormState = [
  { input: FinancialScorecardFormSchemaType } | undefined,
  Dispatch<SetStateAction<{ input: FinancialScorecardFormSchemaType } | undefined>>,
];

interface AnnualisedDataDrawerProps {
  isOpen: boolean;
  onClose: () => void;
  currentPeriodIndex: number;
  scorecardData?: App.Calculators.FinancialScorecards.Data.Scorecard;
  currentFormState?: ScorecardFormState;
}

const ResetAnnualisedButton = memo(({ onClick }: { onClick: () => void }) => {
  return (
    <Tooltip title={'Reset Annualised'} placement={'top'}>
      <IconButton onClick={onClick}>
        <RestoreOutlined color={'primary'} />
      </IconButton>
    </Tooltip>
  );
});

const transformResponse = (data: App.Calculators.FinancialScorecards.Data.Period): Partial<PeriodFormSchemaType> => {
  return {
    year: data?.year,
    dataType: data?.dataType,
    numberOfMonths: data?.numberOfMonths,
    operatingRevenue: data?.operatingRevenue.value,
    costOfGoodsSold: data?.costOfGoodsSold.value,
    taxPaid: data?.taxPaid.value,
    netProfitBeforeTax: data?.netProfitBeforeTax.value,
    interestPaid: data?.interestPaid.value,
    depreciationAmount: data?.depreciationAmount.value,
    amortisationAmount: data?.amortisationAmount?.value ?? '',
    incomeExpenseAdjustments: data?.incomeExpenseAdjustments?.map((adjustment) => ({
      id: adjustment.id,
      description: adjustment.description,
      amount: adjustment.amount?.value ?? '',
    })),
    totalIncomeExpenseAdjustments: data?.totalIncomeExpenseAdjustments?.value ?? '0',
    ownersSalaryAdjustments: data?.ownersSalaryAdjustments.value,
    dividends: data?.dividends.value,
  };
};

export const AnnualiseDataDrawer = ({
  isOpen,
  onClose,
  currentPeriodIndex,
  scorecardData,
  currentFormState,
}: AnnualisedDataDrawerProps) => {
  const [formState, setFormState] = currentFormState ?? [];
  const [initialAnnualised, setInitialAnnualisedState] = useState<Partial<PeriodFormSchemaType>>();
  const debounceFormState = useDebounce(formState, 200);

  const { data, isFetchedAfterMount } = useAnnualiseFinancialScorecard(
    debounceFormState?.input?.periods?.[currentPeriodIndex],
    isOpen
  );

  const { register, control, watch, setValue, getValues, handleSubmit } = useFormContext<{
    input: FinancialScorecardFormSchemaType;
  }>();

  const { errors } = useFormState({ control });

  const resetForm = useCallback(() => {
    setValue(`input.periods.${currentPeriodIndex}.annualised`, initialAnnualised?.annualised);
    setInitialAnnualisedState(undefined);
    onClose();
  }, [currentPeriodIndex, initialAnnualised, onClose, setValue]);

  const initialiseForm: boolean = useMemo(
    () => !!data && isFetchedAfterMount && !initialAnnualised,
    [data, initialAnnualised, isFetchedAfterMount]
  );

  const watchAnnualised = watch(`input.periods.${currentPeriodIndex}.annualised`);

  const incomeAdjustments = getValues('input.collectedIncomeExpenseAdjustments');

  const debouncedHandleSubmit = useMemo(
    () =>
      debounce(() => {
        handleSubmit(
          (values) => setFormState?.(values),
          (errors) => console.error('Form errors: ', errors)
        )();
      }, 200),
    [handleSubmit, setFormState]
  );

  useEffect(() => {
    if (!isOpen) return;

    if (initialiseForm) {
      const annualisedResponse = transformResponse(data!);

      setValue(`input.periods.${currentPeriodIndex}.annualised`, {
        ...getValues(`input.periods.${currentPeriodIndex}`),
        ...annualisedResponse,
      });
      setInitialAnnualisedState(transformResponse(data!));
      return;
    }

    const formWatch = watch((_, { name }) => {
      if (!name?.includes('annualised')) return;

      debouncedHandleSubmit();
    });

    return () => formWatch.unsubscribe();
  }, [
    currentPeriodIndex,
    data,
    debouncedHandleSubmit,
    getValues,
    handleSubmit,
    initialiseForm,
    isOpen,
    scorecardData?.periods,
    setFormState,
    setValue,
    watch,
  ]);

  return (
    <BaseDrawer
      data-test-id={'annualised-data-drawer'}
      open={isOpen}
      title="Annualise Data"
      onClose={resetForm}
      primaryAction={{
        text: 'Save Annualised Data',
        onClick: () => {
          setValue(`input.periods.${currentPeriodIndex}`, {
            ...getValues(`input.periods.${currentPeriodIndex}`),
            ...watchAnnualised,
            annualisationCommentary: getValues(`input.periods.${currentPeriodIndex}.annualisationCommentary`),
            dataType: 'Annualised',
          });

          resetForm();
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
                <TableCell />
                <TableCell key={`interim-amount`} width={180} align={'right'}>
                  Interim Amount
                </TableCell>
                <TableCell key={`annualised-amount`} width={180} align={'right'}>
                  Annualised Amount
                </TableCell>
                <TableCell width={75} />
              </TableRow>
            </TableHead>
            <TableBody>
              <TableRow>
                <TableCell>Number of Months</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.numberOfMonths`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.numberOfMonths}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.numberOfMonths?.message}
                    renderField={(error) => (
                      <TextField
                        id={`periods.${currentPeriodIndex}.numberOfMonths`}
                        error={error}
                        {...register(`input.periods.${currentPeriodIndex}.numberOfMonths`)}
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.numberOfMonths}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.annualised?.numberOfMonths?.message}
                    renderField={(error) => (
                      <TextField
                        id={`numberOfMonths`}
                        error={error}
                        {...register(`input.periods.${currentPeriodIndex}.annualised.numberOfMonths`)}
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.operatingRevenue}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.operatingRevenue?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.operatingRevenue`}
                        name={`input.periods.${currentPeriodIndex}.operatingRevenue`}
                        decimalScale={0}
                        placeholder="0"
                        error={error}
                        allowNegative={true}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`operatingRevenue`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.operatingRevenue}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.annualised?.operatingRevenue?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`operatingRevenue`}
                        name={`input.periods.${currentPeriodIndex}.annualised.operatingRevenue`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={40}>
                  {initialAnnualised && watchAnnualised?.operatingRevenue !== initialAnnualised.operatingRevenue && (
                    <ResetAnnualisedButton
                      onClick={() =>
                        setValue(
                          `input.periods.${currentPeriodIndex}.annualised.operatingRevenue`,
                          initialAnnualised?.operatingRevenue ?? ''
                        )
                      }
                    />
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Cost of Goods Sold</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`input.periods.${currentPeriodIndex}.costOfGoodsSold`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.costOfGoodsSold}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.costOfGoodsSold?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.costOfGoodsSold`}
                        name={`input.periods.${currentPeriodIndex}.costOfGoodsSold`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.costOfGoodsSold}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.annualised?.costOfGoodsSold?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`costOfGoodsSold`}
                        name={`input.periods.${currentPeriodIndex}.annualised.costOfGoodsSold`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={40}>
                  {initialAnnualised && watchAnnualised?.costOfGoodsSold !== initialAnnualised.costOfGoodsSold && (
                    <ResetAnnualisedButton
                      onClick={() =>
                        setValue(
                          `input.periods.${currentPeriodIndex}.annualised.costOfGoodsSold`,
                          initialAnnualised?.costOfGoodsSold ?? ''
                        )
                      }
                    />
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Gross Profit (Margin)</TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {scorecardData?.periods?.[currentPeriodIndex]?.grossProfit.currency || formatCurrency(0)} (
                    {scorecardData?.periods?.[currentPeriodIndex]?.grossMargin ?? 0}%)
                  </Typography>
                </TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {data?.grossProfit.currency || formatCurrency(0)} ({data?.grossMargin ?? 0}%)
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.netProfitBeforeTax}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.netProfitBeforeTax?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.netProfitBeforeTax`}
                        name={`input.periods.${currentPeriodIndex}.netProfitBeforeTax`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                        disabled
                      />
                    )}
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`netProfitBeforeTax`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.netProfitBeforeTax}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.annualised?.netProfitBeforeTax?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`netProfitBeforeTax`}
                        name={`input.periods.${currentPeriodIndex}.annualised.netProfitBeforeTax`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                      />
                    )}
                  />
                </TableCell>
                <TableCell width={40}>
                  {initialAnnualised &&
                    watchAnnualised?.netProfitBeforeTax !== initialAnnualised.netProfitBeforeTax && (
                      <ResetAnnualisedButton
                        onClick={() =>
                          setValue(
                            `input.periods.${currentPeriodIndex}.annualised.netProfitBeforeTax`,
                            initialAnnualised?.netProfitBeforeTax ?? ''
                          )
                        }
                      />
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.taxPaid}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.taxPaid?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.taxPaid`}
                        name={`input.periods.${currentPeriodIndex}.taxPaid`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.taxPaid}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.annualised?.taxPaid?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`taxPaid`}
                        name={`input.periods.${currentPeriodIndex}.annualised.taxPaid`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {initialAnnualised && watchAnnualised?.taxPaid !== initialAnnualised.taxPaid && (
                    <ResetAnnualisedButton
                      onClick={() =>
                        setValue(
                          `input.periods.${currentPeriodIndex}.annualised.taxPaid`,
                          initialAnnualised?.taxPaid ?? ''
                        )
                      }
                    />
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
                  <Typography align="right">{data?.netProfitAfterTax.currency || formatCurrency(0)}</Typography>
                </TableCell>
                <TableCell></TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Interest Paid</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.interestPaid`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.interestPaid}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.interestPaid?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.interestPaid`}
                        name={`input.periods.${currentPeriodIndex}.interestPaid`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.interestPaid}
                    errorMessage={errors?.input?.periods?.[currentPeriodIndex]?.annualised?.interestPaid?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`interestPaid`}
                        name={`input.periods.${currentPeriodIndex}.annualised.interestPaid`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {initialAnnualised && watchAnnualised?.interestPaid !== initialAnnualised.interestPaid && (
                    <ResetAnnualisedButton
                      onClick={() =>
                        setValue(
                          `input.periods.${currentPeriodIndex}.annualised.interestPaid`,
                          initialAnnualised?.interestPaid ?? ''
                        )
                      }
                    />
                  )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Depreciation</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.depreciationAmount`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.depreciationAmount}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.depreciationAmount?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.depreciationAmount`}
                        name={`input.periods.${currentPeriodIndex}.depreciationAmount`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.depreciationAmount}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.annualised?.depreciationAmount?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`depreciationAmount`}
                        name={`input.periods.${currentPeriodIndex}.annualised.depreciationAmount`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {initialAnnualised &&
                    watchAnnualised?.depreciationAmount !== initialAnnualised.depreciationAmount && (
                      <ResetAnnualisedButton
                        onClick={() =>
                          setValue(
                            `input.periods.${currentPeriodIndex}.annualised.depreciationAmount`,
                            initialAnnualised?.depreciationAmount ?? ''
                          )
                        }
                      />
                    )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Amortisation</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.amortisationAmount`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.amortisationAmount}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.amortisationAmount?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.amortisationAmount`}
                        name={`input.periods.${currentPeriodIndex}.amortisationAmount`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                        disabled
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`amortisationAmount`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.amortisationAmount}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.annualised?.amortisationAmount?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`amortisationAmount`}
                        name={`input.periods.${currentPeriodIndex}.annualised.amortisationAmount`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {initialAnnualised &&
                    watchAnnualised?.amortisationAmount !== initialAnnualised.amortisationAmount && (
                      <ResetAnnualisedButton
                        onClick={() =>
                          setValue(
                            `input.periods.${currentPeriodIndex}.annualised.amortisationAmount`,
                            initialAnnualised?.amortisationAmount ?? ''
                          )
                        }
                      />
                    )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Total Income/(Expense) Adjustments*</TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {scorecardData?.periods?.[currentPeriodIndex]?.totalIncomeExpenseAdjustments?.currency ||
                      formatCurrency(0)}
                  </Typography>
                </TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {data?.totalIncomeExpenseAdjustments?.currency || formatCurrency(0)}
                  </Typography>
                </TableCell>
                <TableCell />
              </TableRow>
              {incomeAdjustments.map((incomeAdjustment, index) => (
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
                  <TableCell width={150} align={'right'}>
                    <NumericFormat
                      disabled
                      customInput={TextField}
                      placeholder={'0'}
                      decimalScale={0}
                      thousandSeparator={','}
                      allowNegative={true}
                      slotProps={{
                        input: {
                          startAdornment: <InputAdornment position="start">$</InputAdornment>,
                          inputProps: { style: { textAlign: 'right' } },
                        },
                      }}
                      value={
                        scorecardData?.periods?.[currentPeriodIndex]?.incomeExpenseAdjustments?.find(
                          (adjustment) => adjustment.id === incomeAdjustment.id
                        )?.amount?.value ?? '0'
                      }
                    />
                  </TableCell>
                  <TableCell width={150} align={'right'}>
                    <FieldWrapper
                      fieldId={`incomeAdjustments.${index}.amount`}
                      error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.ownersSalaryAdjustments}
                      errorMessage={
                        errors.input?.periods?.[currentPeriodIndex]?.annualised?.ownersSalaryAdjustments?.message
                      }
                      renderField={(error, id) => (
                        <CurrencyField
                          control={control}
                          id={id}
                          name={`input.periods.${currentPeriodIndex}.annualised.incomeExpenseAdjustments.${index}.amount`}
                          decimalScale={0}
                          allowNegative={true}
                          placeholder="0"
                          error={error}
                          sx={(theme) => ({
                            backgroundColor: theme.palette.common.white,
                          })}
                        />
                      )}
                      disableHelperText
                    />
                  </TableCell>

                  <TableCell>
                    {initialAnnualised &&
                      watchAnnualised?.incomeExpenseAdjustments.find(
                        (adjustment) => adjustment.id === incomeAdjustment.id
                      )?.amount !==
                        initialAnnualised?.incomeExpenseAdjustments?.find(
                          (adjustment) => adjustment.id === incomeAdjustment.id
                        )?.amount && (
                        <ResetAnnualisedButton
                          onClick={() =>
                            setValue(
                              `input.periods.${currentPeriodIndex}.annualised.incomeExpenseAdjustments.${index}.amount`,
                              initialAnnualised?.incomeExpenseAdjustments?.find(
                                (adjustment) => adjustment.id === incomeAdjustment.id
                              )?.amount ?? ''
                            )
                          }
                        />
                      )}
                  </TableCell>
                </TableRow>
              ))}
              <TableRow>
                <TableCell>EBITDA</TableCell>
                <TableCell width={150}>
                  <Typography align="right">
                    {scorecardData?.periods?.[currentPeriodIndex]?.ebitda.currency || formatCurrency(0)}
                  </Typography>
                </TableCell>
                <TableCell width={150}>
                  <Typography align="right">{data?.ebitda.currency || formatCurrency(0)}</Typography>
                </TableCell>
                <TableCell></TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Owners' Salary Adjustments</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.ownersSalaryAdjustments`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.ownersSalaryAdjustments}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.ownersSalaryAdjustments?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.ownersSalaryAdjustments`}
                        name={`input.periods.${currentPeriodIndex}.ownersSalaryAdjustments`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.ownersSalaryAdjustments}
                    errorMessage={
                      errors.input?.periods?.[currentPeriodIndex]?.annualised?.ownersSalaryAdjustments?.message
                    }
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`ownersSalaryAdjustments`}
                        name={`input.periods.${currentPeriodIndex}.annualised.ownersSalaryAdjustments`}
                        decimalScale={0}
                        allowNegative={true}
                        placeholder="0"
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {initialAnnualised &&
                    watchAnnualised?.ownersSalaryAdjustments !== initialAnnualised.ownersSalaryAdjustments && (
                      <ResetAnnualisedButton
                        onClick={() =>
                          setValue(
                            `input.periods.${currentPeriodIndex}.annualised.ownersSalaryAdjustments`,
                            initialAnnualised?.ownersSalaryAdjustments ?? ''
                          )
                        }
                      />
                    )}
                </TableCell>
              </TableRow>
              <TableRow>
                <TableCell>Dividends</TableCell>
                <TableCell width={150}>
                  <FieldWrapper
                    fieldId={`periods.${currentPeriodIndex}.dividends`}
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.dividends}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.dividends?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`periods.${currentPeriodIndex}.dividends`}
                        name={`input.periods.${currentPeriodIndex}.dividends`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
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
                    error={!!errors.input?.periods?.[currentPeriodIndex]?.annualised?.dividends}
                    errorMessage={errors.input?.periods?.[currentPeriodIndex]?.annualised?.dividends?.message}
                    renderField={(error) => (
                      <CurrencyField
                        control={control}
                        id={`dividends`}
                        name={`input.periods.${currentPeriodIndex}.dividends`}
                        decimalScale={0}
                        placeholder="0"
                        allowNegative={true}
                        error={error}
                      />
                    )}
                    disableHelperText
                  />
                </TableCell>
                <TableCell>
                  {initialAnnualised && watchAnnualised?.dividends !== initialAnnualised.dividends && (
                    <ResetAnnualisedButton
                      onClick={() =>
                        setValue(
                          `input.periods.${currentPeriodIndex}.annualised.dividends`,
                          initialAnnualised?.dividends ?? ''
                        )
                      }
                    />
                  )}
                </TableCell>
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
