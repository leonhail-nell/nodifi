import { zodResolver } from '@hookform/resolvers/zod';
import AddOutlined from '@mui/icons-material/AddOutlined';
import CalendarMonth from '@mui/icons-material/CalendarMonth';
import DeleteOutlined from '@mui/icons-material/DeleteOutlined';
import Notes from '@mui/icons-material/Notes';
import Tune from '@mui/icons-material/Tune';
import {
  Box,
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
import Grid from '@mui/material/Grid';
import { t } from '@nodifi/i18n';
import {
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  EnumsLenderSlug,
  EnumsRepaymentType,
  NodifiEnumValuesPaymentTerm,
  TypeOfEnumsApplicationsProductType,
} from '@nodifi/types';
import { isNumber, itemExists } from '@nodifi/utils';
import currency from 'currency.js';
import { format } from 'date-fns';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { UseFormReturn, useFieldArray, useForm, useWatch } from 'react-hook-form';
import { AmortisationCalculatorPaymentFrequencyDefault, DateFormat } from '../../constants';
import { useLenders } from '../../hooks';
import { StructuredPaymentPeriodsRequest } from '../../hooks/AmortisationCalculator/useStructuredPaymentPeriods';
import {
  AmortisationCalculatorFormSchemaType,
  StructuredPaymentsFormSchemaType,
  structuredPaymentsFormSchema,
} from '../../schemas';
import { LayoutGrid } from '../common/LayoutGrid/LayoutGrid';
import { LayoutGridItem } from '../common/LayoutGrid/LayoutGridItem';
import { AutocompleteField } from '../Forms/AutocompleteField.component';
import { CheckboxField } from '../Forms/CheckboxField.component';
import { CurrencyField } from '../Forms/CurrencyField.component';
import { StyledTableRow } from '../Tables/StyledTableRow.component';
import { AmortisationCalculatorAction } from './AmortisationCalculatorAction.component';
import { AmortisationCalculatorBalloonDetails } from './AmortisationCalculatorBalloonDetails.component';
import { AmortisationCalculatorBrokerage } from './AmortisationCalculatorBrokerage';
import { AmortisationCalculatorDisclaimer } from './AmortisationCalculatorDisclaimer.component';
import { AmortisationCalculatorFeeDetails } from './AmortisationCalculatorFeeDetails.component';
import { AmortisationCalculatorFundingDetails } from './AmortisationCalculatorFundingDetails.component';
import { AmortisationCalculatorFundingRequirements } from './AmortisationCalculatorFundingRequirements.component';
import { AmortisationCalculatorLoanDetails } from './AmortisationCalculatorLoanDetails.component';
import { AmortisationCalculatorProduct } from './AmortisationCalculatorProduct.component';
import { AmortisationCalculatorRepaymentSchedule } from './AmortisationCalculatorRepaymentSchedule.component';
import { AmortisationCalculatorSummary } from './AmortisationCalculatorSummary.component';

type AmortisationCalculatorProps = {
  isFetching: boolean;
  isError: boolean;
  onCalculate: () => void;
  results?: App.Calculators.StructuredPayments.Data.Output;
  structuredPaymentPeriods?: App.Calculators.StructuredPayments.Data.Responses.Period[];
  onSetStructuredPayments: (data?: StructuredPaymentPeriodsRequest) => void;
  isQuoteCalculator?: boolean;
  isStandalone?: boolean;
} & UseFormReturn<AmortisationCalculatorFormSchemaType>;

export const AmortisationCalculator = ({
  control,
  onCalculate,
  results,
  setValue,
  clearErrors,
  onSetStructuredPayments,
  trigger,
  watch,
  register,
  isFetching,
  isError,
  structuredPaymentPeriods = [],
  isQuoteCalculator = false,
  isStandalone = false,
}: AmortisationCalculatorProps) => {
  const [tab, setTab] = useState<'configuration' | 'repayment-schedule' | 'notes'>('configuration');
  const { data: lenders } = useLenders({ includeOther: true });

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
      plusRegularPayment: false,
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
    brokerageAmount,
    estimatedSettlementDate,
    paymentTerms,
    term,
    repaymentType,
  ] = useWatch({
    control,
    name: [
      'type',
      'wholesaleRate',
      'paymentFrequency',
      'brokerage.amount',
      'estimatedSettlementDate',
      'paymentTerms',
      'term',
      'repaymentType',
    ],
  });

  const handleLenderChange = useCallback(
    (slug: string) => {
      if (slug !== EnumsLenderSlug.Other) {
        setValue('otherLenderName', '');
      }
    },
    [setValue]
  );

  const handleChangeType = useCallback(
    (type: TypeOfEnumsApplicationsProductType) => {
      if (type === EnumsApplicationsProductType.ChattelMortgageSSA) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('gstFreeAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('loanReason', '');
        setValue('structuredPayments', []);
        setValue('paymentTerms', NodifiEnumValuesPaymentTerm.InAdvance);
        onSetStructuredPayments(undefined);
      } else if (type === EnumsApplicationsProductType.ConsumerLoan) {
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
        setValue('paymentTerms', NodifiEnumValuesPaymentTerm.InArrears);
        onSetStructuredPayments(undefined);
      } else if (type === EnumsApplicationsProductType.PersonalLoan) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('gstFreeAmount', '');
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('financedPolicies', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('brokerage.method', EnumsFinancialMethod.Dollar);
        setValue('brokerage.amount', '');
        setValue('brokerage.percentage', '');
        setValue('itcApplies', false);
        setValue('structuredPayments', []);
        setValue('paymentTerms', NodifiEnumValuesPaymentTerm.InArrears);
        onSetStructuredPayments(undefined);
      } else if (type === EnumsApplicationsProductType.LeaseNovatedLease) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('financedPolicies', '');
        setValue('loanReason', '');
        setValue('itcApplies', false);
        setValue('structuredPayments', []);
        setValue('paymentTerms', NodifiEnumValuesPaymentTerm.InAdvance);
        onSetStructuredPayments(undefined);
      } else if (type === EnumsApplicationsProductType.RentalOperatingLease) {
        setValue('gstFreeAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('loanReason', '');
        setValue('itcApplies', false);
        setValue('structuredPayments', []);
        setValue('paymentTerms', NodifiEnumValuesPaymentTerm.InAdvance);
        onSetStructuredPayments(undefined);
      } else if (type === EnumsApplicationsProductType.InsurancePremiumFunding) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('gstFreeAmount', '');
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('financedPolicies', '');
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
        setValue('structuredPayments', []);
        setValue('paymentTerms', NodifiEnumValuesPaymentTerm.InAdvance);
        onSetStructuredPayments(undefined);
      } else if (type === EnumsApplicationsProductType.InvestmentCommercialProperty) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('gstFreeAmount', '');
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('financedPolicies', '');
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
        setValue('originationFee', '');
        setValue('originationFeeFinanced', false);
        setValue('riskFee', '');
        setValue('riskFeeFinanced', false);
        setValue('ppsrFee', '');
        setValue('ppsrFeeFinanced', false);
        setValue('itcApplies', false);
        setValue('structuredPayments', []);
        setValue('paymentTerms', NodifiEnumValuesPaymentTerm.InArrears);
        onSetStructuredPayments(undefined);
      }

      setValue('paymentFrequency', AmortisationCalculatorPaymentFrequencyDefault.value);
      setValue('repaymentType', EnumsRepaymentType.PrincipalAndInterest);
      clearErrors();
    },
    [clearErrors, onSetStructuredPayments, setValue]
  );

  const handleAppendStructuredPayment = useCallback(() => {
    structuredPaymentsHandleSubmit(
      (data) => {
        const periods = structuredPaymentPeriods?.slice(data.from.period - 1, data.to.period) ?? [];

        periods.forEach(({ period, formattedDate }) => {
          append({
            period,
            date: formattedDate,
            paymentAmount: data.paymentAmount,
            plusRegularPayment: data.plusRegularPayment,
          });
        });

        structuredPaymentsReset();
      },
      (errors) => console.error('form errors:', errors)
    )();
  }, [append, structuredPaymentPeriods, structuredPaymentsHandleSubmit, structuredPaymentsReset]);

  const handleRemoveStructuredPayment = useCallback(
    (index: number) => {
      remove(index);
    },
    [remove]
  );

  const showRepaymentSchedule = useMemo(
    () =>
      type !== EnumsApplicationsProductType.RentalOperatingLease && repaymentType !== EnumsRepaymentType.InterestOnly,
    [type, repaymentType]
  );

  useEffect(() => {
    if (!showRepaymentSchedule && tab === 'repayment-schedule') {
      setTab('configuration');
    }
  }, [showRepaymentSchedule, tab]);

  const regularRepayment = useMemo(() => {
    return type === EnumsApplicationsProductType.LeaseNovatedLease
      ? results?.repaymentExGst.value
      : results?.regularPayment.value;
  }, [results?.regularPayment.value, results?.repaymentExGst.value, type]);

  useEffect(() => {
    if (
      !structuredPaymentPeriods.length &&
      paymentFrequency === 'Structured' &&
      estimatedSettlementDate &&
      term &&
      paymentTerms
    ) {
      onSetStructuredPayments({
        estimatedSettlementDate,
        term,
        paymentTerms,
      });
    }

    const formWatch = watch(
      (
        {
          paymentFrequency,
          estimatedSettlementDate,
          term,
          purchaseAmount,
          cashDeposit,
          tradeInAmount,
          payoutAmount,
          financedPolicies,
          balloon,
          brokerage,
          paymentTerms,
        },
        { name, type }
      ) => {
        if (type !== 'change') return;

        const amount =
          Number(purchaseAmount) -
          Number(cashDeposit) -
          Number(tradeInAmount) +
          Number(payoutAmount) +
          Number(financedPolicies);

        if (
          balloon?.method === EnumsFinancialMethod.Percentage &&
          (name === 'balloon.percentage' ||
            name === 'purchaseAmount' ||
            name === 'cashDeposit' ||
            name === 'tradeInAmount' ||
            name === 'payoutAmount' ||
            name === 'financedPolicies' ||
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
            name === 'financedPolicies' ||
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
            name === 'financedPolicies' ||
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
            name === 'financedPolicies' ||
            name === 'gstFreeAmount')
        ) {
          setValue('brokerage.percentage', ((Number(brokerage?.amount || 0) / amount) * 100).toFixed(2));
        }

        if (name === 'paymentFrequency') {
          setValue('structuredPayments', []);
        }

        if (paymentFrequency === 'Structured' && estimatedSettlementDate && term && paymentTerms) {
          onSetStructuredPayments({
            estimatedSettlementDate,
            term,
            paymentTerms,
          });
        }
      }
    );

    return () => formWatch.unsubscribe();
  }, [
    onSetStructuredPayments,
    setValue,
    watch,
    estimatedSettlementDate,
    term,
    paymentTerms,
    paymentFrequency,
    structuredPaymentPeriods,
  ]);

  return (
    <>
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
          {showRepaymentSchedule && (
            <Tab
              label={isStandalone ? 'Amortisation Schedule' : 'Repayment Schedule'}
              icon={<CalendarMonth />}
              iconPosition={'start'}
              value={'repayment-schedule'}
            />
          )}
          {isQuoteCalculator && !isStandalone && (
            <Tab label={'Notes'} icon={<Notes />} iconPosition={'start'} value={'notes'} />
          )}
        </Tabs>
      </Stack>

      {tab === 'configuration' && (
        <Stack spacing={1} divider={<Divider />}>
          {/* NAME */}
          <Grid container spacing={2} marginY={1}>
            <Grid size={{ xs: 12, md: 3 }}>
              <Stack>
                <Typography variant="h4">Name</Typography>
              </Stack>
            </Grid>

            <Grid size={{ xs: 12, md: 9 }}>
              <TextField fullWidth {...register('name')} />
            </Grid>
          </Grid>

          {/* PRODUCT */}
          <Grid container spacing={2} marginTop={1}>
            <Grid size={{ xs: 12, md: 3 }}>
              <Stack>
                <Typography variant="h4">Product</Typography>
                {!isQuoteCalculator && (
                  <Typography variant="small">
                    The Product Type is populated from this application's loan details.
                  </Typography>
                )}
              </Stack>
            </Grid>

            <Grid size={{ xs: 12, md: 9 }}>
              <AmortisationCalculatorProduct
                control={control}
                lenders={lenders}
                type={type}
                onLenderChange={handleLenderChange}
                onChangeType={handleChangeType}
                register={register}
                watch={watch}
                showLenderDropdown={isQuoteCalculator}
                disableLoanFields={!isQuoteCalculator}
              />
            </Grid>
          </Grid>

          {/* FUNDING REQUIREMENTS */}
          {itemExists(
            [
              EnumsApplicationsProductType.ChattelMortgageSSA,
              EnumsApplicationsProductType.ConsumerLoan,
              EnumsApplicationsProductType.LeaseNovatedLease,
              EnumsApplicationsProductType.RentalOperatingLease,
            ],
            type
          ) && (
            <Grid container spacing={2} marginY={1}>
              <Grid size={{ xs: 12, md: 3 }}>
                <Stack>
                  <Typography variant="h4">Funding Requirements</Typography>
                </Stack>
              </Grid>

              <Grid size={{ xs: 12, md: 9 }}>
                <AmortisationCalculatorFundingRequirements
                  type={type}
                  control={control}
                  trigger={trigger}
                  setValue={setValue}
                />
              </Grid>
            </Grid>
          )}

          {/* FUNDING DETAILS */}
          {itemExists(
            [
              EnumsApplicationsProductType.PersonalLoan,
              EnumsApplicationsProductType.LeaseNovatedLease,
              EnumsApplicationsProductType.InsurancePremiumFunding,
              EnumsApplicationsProductType.InvestmentCommercialProperty,
            ],
            type
          ) && (
            <Grid container spacing={2} marginY={1}>
              <Grid size={{ xs: 12, md: 3 }}>
                <Stack>
                  <Typography variant="h4">Funding</Typography>
                </Stack>
              </Grid>

              <Grid size={{ xs: 12, md: 9 }}>
                <AmortisationCalculatorFundingDetails control={control} type={type} />
              </Grid>
            </Grid>
          )}

          <Grid container spacing={2} marginY={1}>
            <Grid size={{ xs: 12, md: 3 }}>
              <Stack>
                <Typography variant="h4">Term</Typography>
              </Stack>
            </Grid>

            <Grid size={{ xs: 12, md: 9 }}>
              <AmortisationCalculatorLoanDetails control={control} type={type} />
            </Grid>
          </Grid>

          {/* BALLOON DETAILS */}
          {itemExists(
            [
              EnumsApplicationsProductType.ChattelMortgageSSA,
              EnumsApplicationsProductType.ConsumerLoan,
              EnumsApplicationsProductType.LeaseNovatedLease,
              EnumsApplicationsProductType.RentalOperatingLease,
            ],
            type
          ) && (
            <Grid container spacing={2} marginY={1}>
              <Grid size={{ xs: 12, md: 3 }}>
                <Stack>
                  <Typography variant="h4">Balloon</Typography>
                </Stack>
              </Grid>

              <Grid size={{ xs: 12, md: 9 }}>
                <AmortisationCalculatorBalloonDetails control={control} trigger={trigger} />
              </Grid>
            </Grid>
          )}

          {/* BROKERAGE */}
          {itemExists(
            [
              EnumsApplicationsProductType.ChattelMortgageSSA,
              EnumsApplicationsProductType.LeaseNovatedLease,
              EnumsApplicationsProductType.RentalOperatingLease,
              EnumsApplicationsProductType.InsurancePremiumFunding,
            ],
            type
          ) && (
            <Grid container spacing={2} marginY={1}>
              <Grid size={{ xs: 12, md: 3 }}>
                <Stack>
                  <Typography variant="h4">Brokerage</Typography>
                </Stack>
              </Grid>

              <Grid size={{ xs: 12, md: 9 }}>
                <AmortisationCalculatorBrokerage control={control} type={type} trigger={trigger} />
              </Grid>
            </Grid>
          )}

          {/* FEES AND REQUIREMENTS DETAILS */}
          <Grid container spacing={2} marginY={1}>
            <Grid size={{ xs: 12, md: 3 }}>
              <Stack>
                <Typography variant="h4">Fees and Requirements</Typography>
                {!isQuoteCalculator && <Typography variant="small">All fees are inclusive of GST</Typography>}
              </Stack>
            </Grid>

            <Grid size={{ xs: 12, md: 9 }}>
              <AmortisationCalculatorFeeDetails control={control} setValue={setValue} watch={watch} type={type} />
            </Grid>
          </Grid>

          {/* STRUCTURED PAYMENTS */}
          {paymentFrequency === 'Structured' && (
            <Grid container spacing={2} marginY={1}>
              <Grid size={{ xs: 12, md: 3 }}>
                <Stack>
                  <Typography variant="h4">Structured Payments</Typography>
                </Stack>
              </Grid>

              <Grid size={{ xs: 12, md: 9 }}>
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
                          <TableCell>{format(field.date, DateFormat.DAY_MONTH_YEAR)}</TableCell>
                          <TableCell>
                            <CurrencyField
                              fullWidth
                              control={control}
                              placeholder={'0.00'}
                              decimalScale={2}
                              name={`structuredPayments.${index}.paymentAmount`}
                            />
                          </TableCell>
                          <TableCell>
                            <FormControlLabel
                              label={'Plus regular repayment'}
                              control={
                                <CheckboxField
                                  control={control}
                                  name={`structuredPayments.${index}.plusRegularPayment`}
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
                              options={structuredPaymentPeriods ?? []}
                              getOptionLabel={(option) =>
                                typeof option === 'string' ? option : `${option.period} - ${option.formattedDate}`
                              }
                              isOptionEqualToValue={(option, value) => option.period === value.period}
                            />
                            -
                            <AutocompleteField
                              id={'to'}
                              fullWidth
                              name={'to'}
                              control={structuredPaymentsControl}
                              error={!!structuredPaymentsErrors.from || !!structuredPaymentsErrors.to}
                              disableClearable
                              options={structuredPaymentPeriods ?? []}
                              getOptionLabel={(option) =>
                                typeof option === 'string' ? option : `${option.period} - ${option.formattedDate}`
                              }
                              isOptionEqualToValue={(option, value) => option.period === value.period}
                            />
                          </Stack>
                        </TableCell>
                        <TableCell align={'right'}>
                          <CurrencyField
                            fullWidth
                            control={structuredPaymentsControl}
                            name={'paymentAmount'}
                            decimalScale={2}
                            placeholder={'0.00'}
                          />
                        </TableCell>
                        <TableCell>
                          <FormControlLabel
                            label={'Plus regular repayment'}
                            control={<CheckboxField control={structuredPaymentsControl} name={'plusRegularPayment'} />}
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

          {/* SUMMARY */}
          <Grid container spacing={2} marginY={1}>
            <Grid size={{ xs: 12, md: 3 }}>
              <Stack>
                <Typography variant="h4">Summary</Typography>
              </Stack>
            </Grid>

            <Grid size={{ xs: 12, md: 9 }}>
              <AmortisationCalculatorSummary
                type={type}
                control={control}
                effectiveRate={isNumber(results?.effectiveRate) ? `${results.effectiveRate.toFixed(2)}%` : '-'}
                amountFinancedExBrokerage={results?.amountFinancedExBrokerage.currency ?? '-'}
                amountFinancedIncBrokerage={results?.amountFinancedIncBrokerage.currency ?? '-'}
                regularRepayment={regularRepayment}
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
                paymentFrequency={paymentFrequency}
                onCalculate={onCalculate}
                setValue={setValue}
                showError={isError}
                errorMessage={isError ? t('serverError', { ns: 'amortisationCalculator' }) : undefined}
                isLoading={isFetching}
              />
            </Grid>

            <Divider />
          </Grid>

          <AmortisationCalculatorDisclaimer />
        </Stack>
      )}

      {tab === 'repayment-schedule' && (
        <Stack mt={2} spacing={2}>
          <AmortisationCalculatorAction
            control={control}
            onClick={onCalculate}
            isLoading={isFetching}
            showError={isError}
            errorMessage={isError ? t('serverError', { ns: 'amortisationCalculator' }) : undefined}
          />

          <AmortisationCalculatorRepaymentSchedule results={results} />

          <AmortisationCalculatorDisclaimer />
        </Stack>
      )}

      {isQuoteCalculator && tab === 'notes' && (
        <Box marginTop={2}>
          <LayoutGrid breakPoints={{ xs: 4 }} sx={{ width: '100%' }}>
            <Typography variant="h4" component={'label'} htmlFor={'notes'}>
              Calculator Notes
            </Typography>

            <LayoutGridItem breakPoints={{ xs: 8 }}>
              <TextField id={'notes'} {...register('notes')} multiline fullWidth minRows={20} maxRows={40} />
            </LayoutGridItem>
          </LayoutGrid>
        </Box>
      )}
    </>
  );
};
