import {
  AmortisationCalculatorAction,
  AmortisationCalculatorBrokerage,
  AmortisationCalculatorFeeDetails,
  AmortisationCalculatorFundingRequirements,
  AmortisationCalculatorLoanDetails,
  AmortisationCalculatorProduct,
  AmortisationCalculatorSummary,
  AutocompleteField,
  CheckboxField,
  CurrencyField,
  NavigationBack,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  StyledTableRow,
} from '@/components';
import {
  AmortisationCalculatorPaymentFrequencyDefault,
  AmortisationCalculatorType,
  TypeOfAmortisationCalculatorType,
} from '@/constants';
import { useAmortisationCalculator } from '@/hooks';
import {
  AmortisationCalculatorFormSchemaType,
  StructuredPaymentsFormSchemaType,
  amortisationCalculatorFormSchema,
  structuredPaymentsFormSchema,
} from '@/schemas';
import { EnumsFinancialMethod } from '@/types/enums';
import { isNumber, itemExists } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { AddOutlined, CalendarMonth, DeleteOutlined, Tune } from '@mui/icons-material';
import {
  Button,
  Divider,
  FormControlLabel,
  FormHelperText,
  IconButton,
  Stack,
  Tab,
  Table,
  TableBody,
  TableCell,
  TableContainer,
  TableHead,
  Tabs,
  TextField,
  Typography,
} from '@mui/material';
import Grid from '@mui/material/Unstable_Grid2';
import currency from 'currency.js';
import { t } from 'i18next';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useFieldArray, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const AmortisationCalculator = () => {
  const { application } = useParams();
  const [formData, setFormData] = useState<AmortisationCalculatorFormSchemaType>();
  const { data: results, isFetching, isError } = useAmortisationCalculator(formData);

  const [tab, setTab] = useState<'configuration' | 'repayment-schedule'>('configuration');
  const {
    control,
    watch,
    register,
    trigger,
    setValue,
    reset,
    handleSubmit,
    clearErrors,
    formState: { isDirty, errors, isValid },
  } = useForm<AmortisationCalculatorFormSchemaType>({
    resolver: zodResolver(amortisationCalculatorFormSchema),
    mode: 'onBlur',
    defaultValues: {
      name: 'Loan Calculator',
      type: AmortisationCalculatorType.ChattelMortgageSSA,
      estimatedSettlementDate: new Date(),
      purchaseAmount: '',
      cashDeposit: '',
      tradeInAmount: '',
      payoutAmount: '',
      paymentTerms: 'In Arrears',
      term: '60',
      paymentFrequency: 'Monthly',
      wholesaleRate: '6.00',
      fuelEfficient: false,
      isCarLoan: false,
      isGstExempt: false,
      gstFreeAmount: '',
      loanReason: '',
      lctApplies: false,
      purchaseAmountExGst: '',
      balloon: {
        method: EnumsFinancialMethod.Dollar,
        amount: '',
        percentage: '',
      },
      upfrontFees: '',
      financedFees: '',
      monthlyFee: '',
      brokerage: {
        method: EnumsFinancialMethod.Dollar,
        amount: '',
        percentage: '',
      },
      itcApplies: false,
      result: {
        amountFinancedExBrokerage: '',
        amountFinancedIncBrokerage: '',
        effectiveRate: '',
        regularRepayment: '',
        totalRepayments: '',
        totalInterestPayable: '',
        totalAmountFinanced: '',
        totalBalancePayable: '',
        claimableGst: '',
        totalAmountFinancedExBrokerage: '',
        totalAmountFinancedIncBrokerage: '',
        effectiveInterestRate: '',
        repaymentExGst: '',
        repaymentGstAmount: '',
        repaymentTotalIncGst: '',
        luxuryCarTax: '',
        nonClaimableGst: '',
        gstAmount: '',
      },
      structuredPayments: [],
    },
  });

  const {
    control: structuredPaymentsControl,
    handleSubmit: structuredPaymentsHandleSubmit,
    reset: structuredPaymentsReset,
    formState: { errors: structuredPaymentsErrors },
  } = useForm<StructuredPaymentsFormSchemaType>({
    resolver: zodResolver(structuredPaymentsFormSchema),
    mode: 'onBlur',
    defaultValues: {
      // Note: This is required to initialise the form fields in
      // and empty state. If we we use undefined we will throw an error
      // saying we are changing the component from uncontrolled to controlled
      from: null as unknown as undefined,
      to: null as unknown as undefined,
      paymentAmount: '',
      plusRegularRepayment: false,
    },
  });

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'structuredPayments',
  });

  const [
    type,
    wholesaleRate,
    paymentFrequency,
    balloonMethod,
    brokerageMethod,
    purchaseAmount,
    cashDeposit,
    tradeInAmount,
    payoutAmount,
    result,
    brokerageAmount,
  ] = watch([
    'type',
    'wholesaleRate',
    'paymentFrequency',
    'balloon.method',
    'brokerage.method',
    'purchaseAmount',
    'cashDeposit',
    'tradeInAmount',
    'payoutAmount',
    'result',
    'brokerage.amount',
  ]);

  const amountRequired = useMemo(
    () => currency(Number(purchaseAmount) - Number(cashDeposit) - Number(tradeInAmount) + Number(payoutAmount)),
    [cashDeposit, payoutAmount, purchaseAmount, tradeInAmount]
  );

  const handlePurchaseDetailsBlur = useCallback(() => {
    if (amountRequired) {
      trigger('purchaseAmount');
    }
  }, [trigger, amountRequired]);

  const handleChangeType = useCallback(
    (type: TypeOfAmortisationCalculatorType) => {
      if (type === AmortisationCalculatorType.ChattelMortgageSSA) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('gstFreeAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('loanReason', '');
      } else if (type === AmortisationCalculatorType.ConsumerLoan) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('gstFreeAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('loanReason', '');
        setValue('brokerage.method', EnumsFinancialMethod.Dollar);
        setValue('brokerage.amount', '');
        setValue('brokerage.percentage', '');
        setValue('itcApplies', false);
        setValue('structuredPayments', []);
      } else if (type === AmortisationCalculatorType.PersonalLoan) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('gstFreeAmount', '');
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('brokerage.method', EnumsFinancialMethod.Dollar);
        setValue('brokerage.amount', '');
        setValue('brokerage.percentage', '');
        setValue('itcApplies', false);
        setValue('structuredPayments', []);
      } else if (type === AmortisationCalculatorType.LeaseNovatedLease) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('loanReason', '');
        setValue('itcApplies', false);
      } else if (type === AmortisationCalculatorType.RentalOperatingLease) {
        setValue('gstFreeAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('loanReason', '');
        setValue('itcApplies', false);
      } else if (type === AmortisationCalculatorType.InsurancePremiumFunding) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('gstFreeAmount', '');
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('loanReason', '');
        setValue('balloon.method', EnumsFinancialMethod.Dollar);
        setValue('balloon.amount', '');
        setValue('balloon.percentage', '');
        setValue('brokerage.method', EnumsFinancialMethod.Dollar);
        setValue('brokerage.amount', '');
        setValue('brokerage.percentage', '');
        setValue('itcApplies', false);
      }

      setValue('paymentFrequency', AmortisationCalculatorPaymentFrequencyDefault.value);
      clearErrors();
    },
    [clearErrors, setValue]
  );

  const handleCalculate = useCallback(() => {
    handleSubmit(
      (data) => {
        setFormData(data);
        reset(data, { keepValues: true });
      },
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit, reset]);

  const handleAppendStructuredPayment = useCallback(() => {
    structuredPaymentsHandleSubmit(
      (data) => {
        const periods = Array.from({ length: data.to.period - data.from.period + 1 }, (_, i) => i + 1);

        periods.forEach((period) => {
          append({
            period: period,
            date: data.from.date,
            paymentAmount: data.paymentAmount,
            plusRegularRepayment: data.plusRegularRepayment,
          });
        });

        structuredPaymentsReset();
      },
      (errors) => console.warn('form errors:', errors)
    )();
  }, [append, structuredPaymentsHandleSubmit, structuredPaymentsReset]);

  const handleRemoveStructuredPayment = useCallback(
    (index: number) => {
      remove(index);
    },
    [remove]
  );

  useEffect(() => {
    const formWatch = watch(
      ({ purchaseAmount, cashDeposit, tradeInAmount, payoutAmount, balloon, brokerage }, { name, type }) => {
        if (type !== 'change') return;

        const amount = Number(purchaseAmount) - Number(cashDeposit) - Number(tradeInAmount) + Number(payoutAmount);

        if (
          balloon?.method === EnumsFinancialMethod.Percentage &&
          (name === 'balloon.percentage' ||
            name === 'purchaseAmount' ||
            name === 'cashDeposit' ||
            name === 'tradeInAmount' ||
            name === 'payoutAmount' ||
            name === 'gstFreeAmount')
        ) {
          setValue('balloon.amount', ((Number(balloon?.percentage || 0) / 100) * amount).toFixed(2));
        } else if (
          balloon?.method === EnumsFinancialMethod.Dollar &&
          (name === 'balloon.amount' ||
            name === 'purchaseAmount' ||
            name === 'cashDeposit' ||
            name === 'tradeInAmount' ||
            name === 'payoutAmount' ||
            name === 'gstFreeAmount')
        ) {
          setValue('balloon.percentage', ((Number(balloon?.amount || 0) / amount) * 100).toFixed(2));
        }

        if (
          brokerage?.method === EnumsFinancialMethod.Percentage &&
          (name === 'brokerage.percentage' ||
            name === 'purchaseAmount' ||
            name === 'cashDeposit' ||
            name === 'tradeInAmount' ||
            name === 'payoutAmount' ||
            name === 'gstFreeAmount')
        ) {
          setValue('brokerage.amount', ((Number(brokerage?.percentage || 0) / 100) * amount).toFixed(2));
        } else if (
          brokerage?.method === EnumsFinancialMethod.Dollar &&
          (name === 'brokerage.amount' ||
            name === 'purchaseAmount' ||
            name === 'cashDeposit' ||
            name === 'tradeInAmount' ||
            name === 'payoutAmount' ||
            name === 'gstFreeAmount')
        ) {
          setValue('brokerage.percentage', ((Number(brokerage?.amount || 0) / amount) * 100).toFixed(2));
        }

        if (name === 'paymentFrequency') {
          setValue('structuredPayments', []);
        }
      }
    );

    return () => formWatch.unsubscribe();
  }, [amountRequired, balloonMethod, result.amountFinancedExBrokerage, setValue, watch]);

  return (
    <PageContainer size={'xl'} disableGutters={false} sx={{ marginBottom: 16 }}>
      <PageHeader>
        <NavigationBack
          onClick={() => (window.location.href = `/applications/${application}/loan-details`)}
          label={'Deal Enablement'}
        />

        <PageTitle title="Loan Calculator" />
      </PageHeader>

      <PageContent>
        <Stack
          direction="row"
          justifyContent="space-between"
          sx={{
            borderBottom: 1,
            borderColor: 'divider',
            backgroundColor: 'white',
          }}
        >
          <Tabs value={tab} onChange={(_, v) => setTab(v)}>
            <Tab label={'Configuration'} icon={<Tune />} iconPosition={'start'} value={'configuration'} />
            <Tab
              label={'Repayment Schedule'}
              icon={<CalendarMonth />}
              iconPosition={'start'}
              value={'repayment-schedule'}
            />
          </Tabs>
        </Stack>

        {tab === 'configuration' && (
          <Stack spacing={1} divider={<Divider />}>
            {/* NAME */}
            <Grid container spacing={2} marginY={1}>
              <Grid xs={12} md={3}>
                <Stack>
                  <Typography variant="h4">Name</Typography>
                </Stack>
              </Grid>

              <Grid xs={12} md={9}>
                <TextField fullWidth {...register('name')} />
              </Grid>
            </Grid>

            {/* PRODUCT */}
            <Grid container spacing={2} marginTop={1}>
              <Grid xs={12} md={3}>
                <Stack>
                  <Typography variant="h4">Product</Typography>
                </Stack>
              </Grid>

              <Grid xs={12} md={9}>
                <AmortisationCalculatorProduct control={control} onChangeType={handleChangeType} />
              </Grid>
            </Grid>

            {/* FUNDING REQUIREMENTS */}
            {itemExists(
              [
                AmortisationCalculatorType.ChattelMortgageSSA,
                AmortisationCalculatorType.ConsumerLoan,
                AmortisationCalculatorType.LeaseNovatedLease,
                AmortisationCalculatorType.RentalOperatingLease,
              ],
              type
            ) && (
              <Grid container spacing={2} marginY={1}>
                <Grid xs={12} md={3}>
                  <Stack>
                    <Typography variant="h4">Funding Requirements</Typography>
                  </Stack>
                </Grid>

                <Grid xs={12} md={9}>
                  <AmortisationCalculatorFundingRequirements
                    type={type}
                    control={control}
                    errors={errors}
                    amountRequired={amountRequired.format()}
                    onBlur={handlePurchaseDetailsBlur}
                  />
                </Grid>
              </Grid>
            )}

            {/* LOAN DETAILS */}
            <Grid container spacing={2} marginY={1}>
              <Grid xs={12} md={3}>
                <Stack>
                  <Typography variant="h4">Loan Details</Typography>
                </Stack>
              </Grid>

              <Grid xs={12} md={9}>
                <AmortisationCalculatorLoanDetails
                  control={control}
                  type={type}
                  register={register}
                  errors={errors}
                  balloonMethod={balloonMethod}
                  paymentFrequency={paymentFrequency}
                  trigger={trigger}
                />
              </Grid>
            </Grid>

            {/* FEE DETAILS */}
            <Grid container spacing={2} marginY={1}>
              <Grid xs={12} md={3}>
                <Stack>
                  <Typography variant="h4">Fee Details</Typography>
                </Stack>
              </Grid>

              <Grid xs={12} md={9}>
                <AmortisationCalculatorFeeDetails control={control} />
              </Grid>
            </Grid>

            {/* BROKERAGE */}
            {itemExists(
              [
                AmortisationCalculatorType.ChattelMortgageSSA,
                AmortisationCalculatorType.LeaseNovatedLease,
                AmortisationCalculatorType.RentalOperatingLease,
              ],
              type
            ) && (
              <Grid container spacing={2} marginY={1}>
                <Grid xs={12} md={3}>
                  <Stack>
                    <Typography variant="h4">Brokerage</Typography>
                  </Stack>
                </Grid>

                <Grid xs={12} md={9}>
                  <AmortisationCalculatorBrokerage
                    control={control}
                    type={type}
                    brokerageMethod={brokerageMethod}
                    errors={errors}
                    trigger={trigger}
                  />
                </Grid>
              </Grid>
            )}

            {/* SUMMARY */}
            <Grid container spacing={2} marginY={1}>
              <Grid xs={12} md={3}>
                <Stack>
                  <Typography variant="h4">Summary</Typography>
                </Stack>
              </Grid>

              <Grid xs={12} md={9}>
                <AmortisationCalculatorSummary
                  type={type}
                  effectiveRate={isNumber(results?.effectiveRate) ? `${results.effectiveRate.toFixed(2)}%` : '-'}
                  amountFinancedExBrokerage={results?.amountFinancedExBrokerage.currency ?? '-'}
                  amountFinancedIncBrokerage={results?.amountFinancedIncBrokerage.currency ?? '-'}
                  regularRepayment={results?.regularPayment.currency ?? '-'}
                  totalRepayments={results?.totalRepayments.currency ?? '-'}
                  totalInterestPayable={results?.totalInterestPayable.currency ?? '-'}
                  totalAmountFinanced={results?.totalAmountFinanced.currency ?? '-'}
                  totalBalancePayable={results?.totalBalancePayable.currency ?? '-'}
                  claimableGst={results?.claimableGst.currency ?? '-'}
                  totalAmountFinancedExBrokerage={results?.totalAmountFinancedExBrokerage.currency ?? '-'}
                  netBrokerage={currency(brokerageAmount).format()}
                  totalAmountFinancedIncBrokerage={results?.totalAmountFinancedIncBrokerage.currency ?? '-'}
                  baseInterestRate={`${wholesaleRate}%`}
                  effectiveInterestRate={
                    isNumber(results?.effectiveInterestRate) ? `${results.effectiveInterestRate.toFixed(2)}%` : '-'
                  }
                  repaymentExGst={results?.repaymentExGst.currency ?? '-'}
                  repaymentGstAmount={results?.repaymentGstAmount.currency ?? '-'}
                  repaymentTotalIncGst={results?.repaymentTotalIncGst.currency ?? '-'}
                  luxuryCarTax={results?.luxuryCarTax.currency ?? '-'}
                  nonClaimableGst={results?.nonClaimableGst.currency ?? '-'}
                  gstAmount={results?.gstAmount.currency ?? '-'}
                  onCalculate={handleCalculate}
                  showError={!isValid || isError}
                  errorMessage={isError ? t('serverError', { ns: 'amortisationCalculator' }) : undefined}
                  showWarning={isDirty}
                  isLoading={isFetching}
                />
              </Grid>

              <Divider />
            </Grid>

            {/* STRUCTURED PAYMENTS */}
            {paymentFrequency === 'Structured' && (
              <Grid container spacing={2} marginY={1}>
                <Grid xs={12} md={3}>
                  <Stack>
                    <Typography variant="h4">Structured Payments</Typography>
                  </Stack>
                </Grid>

                <Grid xs={12} md={9}>
                  <TableContainer>
                    <Table
                      sx={{
                        tableLayout: 'fixed',
                      }}
                    >
                      <TableHead>
                        <StyledTableRow noCursor>
                          <TableCell width={'120'}>Repayment</TableCell>
                          <TableCell align={'left'}>Date</TableCell>
                          <TableCell width={'200'} align={'right'}>
                            Payment Amount
                          </TableCell>
                          <TableCell width={'260'}></TableCell>
                          <TableCell width={'80'} align={'center'}></TableCell>
                        </StyledTableRow>
                      </TableHead>
                      <TableBody>
                        {fields.map((field, index) => (
                          <StyledTableRow noHover noCursor key={field.id}>
                            <TableCell>{field.period}</TableCell>
                            <TableCell>{field.date}</TableCell>
                            <TableCell>
                              <CurrencyField
                                fullWidth
                                control={control}
                                placeholder={'0'}
                                name={`structuredPayments.${index}.paymentAmount`}
                              />
                            </TableCell>
                            <TableCell>
                              <FormControlLabel
                                label={'Plus regular repayment'}
                                control={
                                  <CheckboxField
                                    control={control}
                                    name={`structuredPayments.${index}.plusRegularRepayment`}
                                  />
                                }
                              />
                            </TableCell>
                            <TableCell align={'center'}>
                              <IconButton onClick={() => handleRemoveStructuredPayment(index)}>
                                <DeleteOutlined color={'error'} />
                              </IconButton>
                            </TableCell>
                          </StyledTableRow>
                        ))}
                        <StyledTableRow noHover noCursor>
                          <TableCell align={'center'} colSpan={2}>
                            <Stack spacing={1} direction={'row'} alignItems={'center'}>
                              <AutocompleteField
                                id={'from'}
                                fullWidth
                                name={'from'}
                                control={structuredPaymentsControl}
                                error={!!structuredPaymentsErrors.from || !!structuredPaymentsErrors.to}
                                disableClearable
                                options={[
                                  { id: '1', period: 1, date: '1/1/2024' },
                                  { id: '2', period: 2, date: '1/2/2024' },
                                  { id: '3', period: 3, date: '1/3/2024' },
                                  { id: '4', period: 4, date: '1/4/2024' },
                                  { id: '5', period: 5, date: '1/5/2024' },
                                  { id: '6', period: 6, date: '1/6/2024' },
                                ]}
                                getOptionLabel={(option) =>
                                  typeof option === 'string' ? option : `${option.period} - ${option.date}`
                                }
                                isOptionEqualToValue={(option, value) => option.id === value.id}
                              />
                              -
                              <AutocompleteField
                                id={'to'}
                                fullWidth
                                name={'to'}
                                control={structuredPaymentsControl}
                                error={!!structuredPaymentsErrors.from || !!structuredPaymentsErrors.to}
                                disableClearable
                                options={[
                                  { id: '1', period: 1, date: '1/1/2024' },
                                  { id: '2', period: 2, date: '1/2/2024' },
                                  { id: '3', period: 3, date: '1/3/2024' },
                                  { id: '4', period: 4, date: '1/4/2024' },
                                  { id: '5', period: 5, date: '1/5/2024' },
                                  { id: '6', period: 6, date: '1/6/2024' },
                                ]}
                                getOptionLabel={(option) =>
                                  typeof option === 'string' ? option : `${option.period} - ${option.date}`
                                }
                                isOptionEqualToValue={(option, value) => option.id === value.id}
                              />
                            </Stack>
                          </TableCell>
                          <TableCell align={'right'}>
                            <CurrencyField
                              fullWidth
                              control={structuredPaymentsControl}
                              name={'paymentAmount'}
                              placeholder={'0'}
                            />
                          </TableCell>
                          <TableCell>
                            <FormControlLabel
                              label={'Plus regular repayment'}
                              control={
                                <CheckboxField control={structuredPaymentsControl} name={'plusRegularRepayment'} />
                              }
                            />
                          </TableCell>
                          <TableCell align={'center'} size={'small'}>
                            <Button
                              variant={'light'}
                              onClick={handleAppendStructuredPayment}
                              startIcon={<AddOutlined />}
                              sx={{
                                minWidth: 0,
                                height: 40,
                                width: 40,
                                '& .MuiButton-startIcon': {
                                  marginLeft: 0,
                                  marginRight: 0,
                                  paddingLeft: 1,
                                  paddingRight: 1,
                                },
                              }}
                            />
                          </TableCell>
                        </StyledTableRow>

                        <StyledTableRow noCursor noHover>
                          <TableCell
                            colSpan={5}
                            sx={{
                              paddingTop: 1,
                            }}
                          >
                            <FormHelperText error={!!(structuredPaymentsErrors.from || structuredPaymentsErrors.to)}>
                              {structuredPaymentsErrors.from?.message || structuredPaymentsErrors.to?.message}
                            </FormHelperText>
                          </TableCell>
                        </StyledTableRow>
                      </TableBody>
                    </Table>
                  </TableContainer>
                </Grid>

                <Divider />
              </Grid>
            )}
          </Stack>
        )}

        {tab === 'repayment-schedule' && (
          <Stack mt={2} spacing={2}>
            <AmortisationCalculatorAction
              showWarning={isDirty}
              onClick={handleCalculate}
              isLoading={isFetching}
              showError={!isValid || isError}
              errorMessage={isError ? t('serverError', { ns: 'amortisationCalculator' }) : undefined}
            />

            <TableContainer>
              <Table>
                <TableHead>
                  <StyledTableRow noCursor>
                    <TableCell>#</TableCell>
                    <TableCell sx={{ minWidth: 120 }}>Date</TableCell>
                    <TableCell align={'right'}>Payment</TableCell>
                    <TableCell align={'right'}>Principal</TableCell>
                    <TableCell align={'right'}>Interest</TableCell>
                    <TableCell align={'right'} sx={{ minWidth: 180 }}>
                      Remaining Principal
                    </TableCell>
                    <TableCell align={'right'} sx={{ minWidth: 180 }}>
                      Balance Inc Interest
                    </TableCell>
                  </StyledTableRow>
                </TableHead>
                <TableBody>
                  {results?.schedule.map((row, index) => (
                    <StyledTableRow noHover noCursor key={index}>
                      <TableCell>{row.period}</TableCell>
                      <TableCell>{row.date}</TableCell>
                      <TableCell align={'right'}>{row.amount.currency}</TableCell>
                      <TableCell align={'right'}>{row.principal.currency}</TableCell>
                      <TableCell align={'right'}>{row.interest.currency}</TableCell>
                      <TableCell align={'right'}>{row.remainingPrincipal.currency}</TableCell>
                      <TableCell align={'right'}>{row.runningBalance.currency}</TableCell>
                    </StyledTableRow>
                  ))}
                </TableBody>
              </Table>
            </TableContainer>
          </Stack>
        )}
      </PageContent>
    </PageContainer>
  );
};
