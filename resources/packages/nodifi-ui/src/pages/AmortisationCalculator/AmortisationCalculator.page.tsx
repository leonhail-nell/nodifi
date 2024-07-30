import {
  AmortisationCalculatorAction,
  AmortisationCalculatorBrokerage,
  AmortisationCalculatorFeeDetails,
  AmortisationCalculatorFundingRequirements,
  AmortisationCalculatorLoanDetails,
  AmortisationCalculatorProduct,
  AmortisationCalculatorSummary,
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
import { AmortisationCalculatorFormSchemaType, amortisationCalculatorFormSchema } from '@/schemas';
import { itemExists } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { CalendarMonth, Tune } from '@mui/icons-material';
import {
  Divider,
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
import { useCallback, useEffect, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const FinancialMethod = {
  Dollar: '$',
  Percentage: '%',
} as const;

export type TypeOfFinancialMethod = (typeof FinancialMethod)[keyof typeof FinancialMethod];

export const AmortisationCalculator = () => {
  const navigate = useNavigate();
  const [tab, setTab] = useState<'configuration' | 'repayment-schedule'>('configuration');
  const {
    control,
    watch,
    register,
    trigger,
    setValue,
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
      term: '0',
      paymentFrequency: 'Monthly',
      wholesaleRate: '6.00',
      fuelEfficient: false,
      isCarLoan: false,
      isGstExempt: false,
      gstFreeAmount: '',
      loanReason: '',
      lctApplies: false,
      purchaseAmountExGst: '',
      requiredAmount: '',
      balloon: {
        method: FinancialMethod.Dollar,
        amount: '',
        percentage: '',
      },
      upfrontFees: '',
      financedFees: '',
      monthlyFee: '',
      brokerage: {
        method: FinancialMethod.Dollar,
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
    },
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
        setValue('requiredAmount', '');
        setValue('loanReason', '');
      } else if (type === AmortisationCalculatorType.ConsumerLoan) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('gstFreeAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('requiredAmount', '');
        setValue('loanReason', '');
        setValue('brokerage.method', FinancialMethod.Dollar);
        setValue('brokerage.amount', '');
        setValue('brokerage.percentage', '');
        setValue('itcApplies', false);
      } else if (type === AmortisationCalculatorType.PersonalLoan) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('purchaseAmount', '');
        setValue('gstFreeAmount', '');
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('brokerage.method', FinancialMethod.Dollar);
        setValue('brokerage.amount', '');
        setValue('brokerage.percentage', '');
        setValue('itcApplies', false);
      } else if (type === AmortisationCalculatorType.LeaseNovatedLease) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('requiredAmount', '');
        setValue('loanReason', '');
        setValue('itcApplies', false);
      } else if (type === AmortisationCalculatorType.RentalOperatingLease) {
        setValue('gstFreeAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('requiredAmount', '');
        setValue('loanReason', '');
        setValue('itcApplies', false);
      } else if (type === AmortisationCalculatorType.InsurancePremiumFunding) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('purchaseAmount', '');
        setValue('gstFreeAmount', '');
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('loanReason', '');
        setValue('balloon.method', FinancialMethod.Dollar);
        setValue('balloon.amount', '');
        setValue('balloon.percentage', '');
        setValue('brokerage.method', FinancialMethod.Dollar);
        setValue('brokerage.amount', '');
        setValue('brokerage.percentage', '');
        setValue('itcApplies', false);
      }

      setValue('paymentFrequency', AmortisationCalculatorPaymentFrequencyDefault.value);
      clearErrors();
    },
    [clearErrors, setValue]
  );

  useEffect(() => {
    const formWatch = watch(({ balloon, brokerage }, { name, type }) => {
      if (type === 'change' && name === 'balloon.percentage') {
        setValue('balloon.amount', ((Number(balloon?.percentage || 0) / 100) * amountRequired.value).toFixed(2));
        return;
      }

      if (type === 'change' && name === 'balloon.amount') {
        setValue('balloon.percentage', ((Number(balloon?.amount || 0) / amountRequired.value) * 100).toFixed(2));
        return;
      }

      if (type === 'change' && name === 'brokerage.percentage') {
        setValue('brokerage.amount', ((Number(brokerage?.percentage || 0) / 100) * amountRequired.value).toFixed(2));
        return;
      }

      if (type === 'change' && name === 'brokerage.amount') {
        setValue('brokerage.percentage', ((Number(brokerage?.amount || 0) / amountRequired.value) * 100).toFixed(2));
        return;
      }
    });

    return () => formWatch.unsubscribe();
  }, [amountRequired, balloonMethod, result.amountFinancedExBrokerage, setValue, watch]);

  return (
    <PageContainer size={'xl'} disableGutters={false} sx={{ marginBottom: 16 }}>
      <PageHeader>
        <NavigationBack onClick={() => navigate(-1)} label={'Deal Enablement'} />

        <PageTitle title="Chattel Mortgage / SSA Loan Calculator" />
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
              <Grid xs={3}>
                <Stack>
                  <Typography variant="h4">Name</Typography>
                </Stack>
              </Grid>

              <Grid xs={9}>
                <TextField fullWidth {...register('name')} />
              </Grid>
            </Grid>

            {/* PRODUCT */}
            <Grid container spacing={2} marginTop={1}>
              <Grid xs={3}>
                <Stack>
                  <Typography variant="h4">Product</Typography>
                </Stack>
              </Grid>

              <Grid xs={9}>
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
                <Grid xs={3}>
                  <Stack>
                    <Typography variant="h4">Funding Requirements</Typography>
                  </Stack>
                </Grid>

                <Grid xs={9}>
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
              <Grid xs={3}>
                <Stack>
                  <Typography variant="h4">Loan Details</Typography>
                </Stack>
              </Grid>

              <Grid xs={9}>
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
              <Grid xs={3}>
                <Stack>
                  <Typography variant="h4">Fee Details</Typography>
                </Stack>
              </Grid>

              <Grid xs={9}>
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
                <Grid xs={3}>
                  <Stack>
                    <Typography variant="h4">Brokerage</Typography>
                  </Stack>
                </Grid>

                <Grid xs={9}>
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
              <Grid xs={3}>
                <Stack>
                  <Typography variant="h4">Summary</Typography>
                </Stack>
              </Grid>

              <Grid xs={9}>
                <AmortisationCalculatorSummary
                  type={type}
                  effectiveRate={result.effectiveRate}
                  amountFinancedExBrokerage={result.amountFinancedExBrokerage}
                  amountFinancedIncBrokerage={result.amountFinancedIncBrokerage}
                  regularRepayment={result.regularRepayment}
                  totalRepayments={result.totalRepayments}
                  totalInterestPayable={result.totalInterestPayable}
                  totalAmountFinanced={result.totalAmountFinanced}
                  totalBalancePayable={result.totalBalancePayable}
                  claimableGst={result.claimableGst}
                  totalAmountFinancedExBrokerage={result.totalAmountFinancedExBrokerage}
                  netBrokerage={currency(brokerageAmount).format()}
                  totalAmountFinancedIncBrokerage={result.totalAmountFinancedIncBrokerage}
                  baseInterestRate={`${wholesaleRate}%`}
                  effectiveInterestRate={result.effectiveInterestRate}
                  repaymentExGst={result.repaymentExGst}
                  repaymentGstAmount={result.repaymentGstAmount}
                  repaymentTotalIncGst={result.repaymentTotalIncGst}
                  luxuryCarTax={result.luxuryCarTax}
                  nonClaimableGst={result.nonClaimableGst}
                  gstAmount={result.gstAmount}
                  onCalculate={() =>
                    handleSubmit(
                      (data) => console.log('success', data),
                      (errors) => console.log('errors', errors)
                    )()
                  }
                  showError={!isValid}
                  showWarning={isDirty}
                />
              </Grid>

              <Divider />
            </Grid>

            {/* STRUCTURED PAYMENTS */}
            <Grid container spacing={2} marginY={1}>
              <Grid xs={3}>
                <Stack>
                  <Typography variant="h4">Structured Payments</Typography>
                </Stack>
              </Grid>

              <Grid xs={9}>
                <TableContainer>
                  <Table>
                    <TableHead>
                      <StyledTableRow noCursor>
                        <TableCell>Repayment</TableCell>
                        <TableCell>Date</TableCell>
                        <TableCell align={'right'}>Payment Amount</TableCell>
                        <TableCell>Comments</TableCell>
                        <TableCell align={'center'}></TableCell>
                      </StyledTableRow>
                    </TableHead>
                    <TableBody>
                      <StyledTableRow noHover noCursor>
                        <TableCell align={'center'}>1</TableCell>
                        <TableCell>01/01/2022</TableCell>
                        <TableCell align={'right'}>$1,000.00</TableCell>
                        <TableCell align={'right'}>$500.00</TableCell>
                        <TableCell align={'right'}>$500.00</TableCell>
                      </StyledTableRow>
                      <StyledTableRow noHover noCursor>
                        <TableCell align={'center'}>2</TableCell>
                        <TableCell>01/02/2022</TableCell>
                        <TableCell align={'right'}>$1,000.00</TableCell>
                        <TableCell align={'right'}>$500.00</TableCell>
                        <TableCell align={'right'}>$500.00</TableCell>
                      </StyledTableRow>
                    </TableBody>
                  </Table>
                </TableContainer>
              </Grid>

              <Divider />
            </Grid>
          </Stack>
        )}

        {tab === 'repayment-schedule' && (
          <Stack mt={2} spacing={2}>
            <AmortisationCalculatorAction
              showWarning={isDirty}
              showError={!isValid}
              onClick={() => console.log('calculate')}
            />

            <TableContainer>
              <Table>
                <TableHead>
                  <StyledTableRow noCursor>
                    <TableCell align={'center'}>#</TableCell>
                    <TableCell>Date</TableCell>
                    <TableCell align={'right'}>Payment</TableCell>
                    <TableCell align={'right'}>Principal</TableCell>
                    <TableCell align={'right'}>Interest</TableCell>
                    <TableCell align={'right'}>Remaining Principal</TableCell>
                    <TableCell align={'right'}>Balance Inc Interest</TableCell>
                  </StyledTableRow>
                </TableHead>
                <TableBody>
                  <StyledTableRow noHover noCursor>
                    <TableCell align={'center'}>1</TableCell>
                    <TableCell>01/01/2022</TableCell>
                    <TableCell align={'right'}>$1,000.00</TableCell>
                    <TableCell align={'right'}>$500.00</TableCell>
                    <TableCell align={'right'}>$250.00</TableCell>
                    <TableCell align={'right'}>$50.00</TableCell>
                    <TableCell align={'right'}>$800.00</TableCell>
                  </StyledTableRow>
                  <StyledTableRow noHover noCursor>
                    <TableCell align={'center'}>2</TableCell>
                    <TableCell>01/02/2022</TableCell>
                    <TableCell align={'right'}>$1,000.00</TableCell>
                    <TableCell align={'right'}>$500.00</TableCell>
                    <TableCell align={'right'}>$250.00</TableCell>
                    <TableCell align={'right'}>$50.00</TableCell>
                    <TableCell align={'right'}>$800.00</TableCell>
                  </StyledTableRow>
                </TableBody>
              </Table>
            </TableContainer>
          </Stack>
        )}
      </PageContent>
    </PageContainer>
  );
};
