import {
  AmortisationCalculatorAction,
  AmortisationCalculatorBrokerage,
  AmortisationCalculatorFeeDetails,
  AmortisationCalculatorFundingRequirements,
  AmortisationCalculatorLoanDetails,
  AmortisationCalculatorProduct,
  AmortisationCalculatorRepaymentRoundingDialog,
  AmortisationCalculatorSummary,
  AutocompleteField,
  CheckboxField,
  CurrencyField,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContainerProps,
  PageContent,
  PageHeader,
  PageHeaderProps,
  PageTitle,
  PageTitleProps,
  StyledTableRow,
} from '@/components';
import {
  AmortisationCalculatorPaymentFrequencyDefault,
  AmortisationCalculatorType,
  Modal,
  TypeOfAmortisationCalculatorType,
} from '@/constants';
import {
  StructuredPaymentPeriodsRequest,
  useAmortisationCalculator,
  useDownloadAmortisationCalculator,
  useGetAmortisationCalculator,
  useModal,
  useStoreAmortisationCalculator,
  useStructuredPaymentPeriods,
} from '@/hooks';
import { useNotifications } from '@/providers';
import {
  AmortisationCalculatorFormSchemaType,
  StructuredPaymentsFormSchemaType,
  amortisationCalculatorFormSchema,
  structuredPaymentsFormSchema,
} from '@/schemas';
import { CalculatorsEnumsCalculatorType, EnumsFinancialMethod } from '@/types/enums';
import { isNumber, itemExists } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { AddOutlined, CalendarMonth, DeleteOutlined, Tune } from '@mui/icons-material';
import {
  Alert,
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

interface AmortisationCalculatorProps extends PageContainerProps {
  pageHeaderProps?: PageHeaderProps;
}

export const AmortisationCalculator = ({ pageHeaderProps, ...rest }: AmortisationCalculatorProps) => {
  const { application } = useParams();
  const [formData, setFormData] = useState<AmortisationCalculatorFormSchemaType>();
  const [structuredPayments, setStructuredPayments] = useState<StructuredPaymentPeriodsRequest>();
  const { mutate: storeAmortisationCalculator } = useStoreAmortisationCalculator();
  const { data: calculatedResults, isFetching, isError } = useAmortisationCalculator(formData);
  const { mutate: downloadCsv, isLoading: downloadCsvIsLoading } = useDownloadAmortisationCalculator();
  const { data: structuredPaymentPeriods } = useStructuredPaymentPeriods(structuredPayments);
  const {
    data: storedCalculator,
    isSuccess: storedCalculatorIsSuccess,
    isFetching: storedCalculatorIsFetching,
  } = useGetAmortisationCalculator(application);
  const { addNotification } = useNotifications();
  const [open, close, isOpen] = useModal(Modal.AmortisationCalculatorRepaymentRounding);

  const [tab, setTab] = useState<'configuration' | 'repayment-schedule'>('configuration');
  const { control, watch, register, trigger, setValue, reset, handleSubmit, clearErrors, getValues } =
    useForm<AmortisationCalculatorFormSchemaType>({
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
        regularRepaymentAdjustment: '',
        itcApplies: false,
        structuredPayments: [],
      },
      ...(storedCalculatorIsSuccess && { values: storedCalculator }),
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
      plusRegularPayment: false,
    },
  });

  const { fields, append, remove } = useFieldArray({
    control,
    name: 'structuredPayments',
  });

  const [type, wholesaleRate, paymentFrequency, brokerageAmount] = watch([
    'type',
    'wholesaleRate',
    'paymentFrequency',
    'brokerage.amount',
  ]);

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
        setValue('structuredPayments', []);
        setStructuredPayments(undefined);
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
        setStructuredPayments(undefined);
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
        setStructuredPayments(undefined);
      } else if (type === AmortisationCalculatorType.LeaseNovatedLease) {
        setValue('purchaseAmountExGst', '');
        setValue('isGstExempt', false);
        setValue('cashDeposit', '');
        setValue('tradeInAmount', '');
        setValue('payoutAmount', '');
        setValue('loanReason', '');
        setValue('itcApplies', false);
        setValue('structuredPayments', []);
        setStructuredPayments(undefined);
      } else if (type === AmortisationCalculatorType.RentalOperatingLease) {
        setValue('gstFreeAmount', '');
        setValue('isCarLoan', false);
        setValue('lctApplies', false);
        setValue('fuelEfficient', false);
        setValue('loanReason', '');
        setValue('itcApplies', false);
        setValue('structuredPayments', []);
        setStructuredPayments(undefined);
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
        setValue('structuredPayments', []);
        setStructuredPayments(undefined);
      }

      setValue('paymentFrequency', AmortisationCalculatorPaymentFrequencyDefault.value);
      clearErrors();
    },
    [clearErrors, setValue]
  );

  const handleSave = useCallback(() => {
    if (!application) return;

    storeAmortisationCalculator(
      {
        application,
        type: CalculatorsEnumsCalculatorType.AmortisationCalculator,
        input: getValues(),
      },
      {
        onSuccess: () =>
          addNotification({
            title: 'Saved loan calculator',
            severity: 'success',
          }),
        onError: () =>
          addNotification({
            title: 'Failed to save loan calculator',
            severity: 'error',
          }),
      }
    );
  }, [addNotification, application, getValues, storeAmortisationCalculator]);

  const handleCalculate = useCallback(() => {
    handleSubmit(
      (data) => {
        // Clear the regular repayment adjustment when we run a new calculation so it doesn't break results
        setFormData({
          ...data,
          regularRepaymentAdjustment: '',
        });

        reset(
          {
            ...data,
            regularRepaymentAdjustment: '',
          },
          { keepValues: false }
        );
      },
      (errors) => console.warn('Form errors:', errors)
    )();
  }, [handleSubmit, reset]);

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
      (errors) => console.warn('form errors:', errors)
    )();
  }, [append, structuredPaymentPeriods, structuredPaymentsHandleSubmit, structuredPaymentsReset]);

  const handleRemoveStructuredPayment = useCallback(
    (index: number) => {
      remove(index);
    },
    [remove]
  );

  const handleExportCsv = useCallback(async () => {
    if (!application) return;

    downloadCsv(application, {
      onError: () => addNotification({ title: 'Failed to download CSV', severity: 'error' }),
    });
  }, [addNotification, application, downloadCsv]);

  const pageActions: PageTitleProps['actions'] = useMemo(() => {
    return [
      {
        label: 'Export CSV',
        onClick: handleExportCsv,
        disabled: downloadCsvIsLoading,
        variant: 'light',
      },
    ];
  }, [handleExportCsv, downloadCsvIsLoading]);

  const results = calculatedResults || storedCalculator?.results;

  const handleSetAdjustment = useCallback(
    (adjustment: number) => {
      setValue(
        'regularRepaymentAdjustment',
        String(
          Number(calculatedResults?.regularPayment.value || storedCalculator?.results.regularPayment.value) + adjustment
        )
      );

      handleSubmit(
        (data) => {
          setFormData(data);
          handleSave();
          reset(data, { keepValues: false });
        },
        (errors) => console.warn('Form errors:', errors)
      )();

      close();
    },
    [
      calculatedResults?.regularPayment.value,
      close,
      handleSave,
      handleSubmit,
      reset,
      setValue,
      storedCalculator?.results.regularPayment.value,
    ]
  );

  const showRegularRepaymentAdjustment = useMemo(() => {
    const existingRegularRepaymentAdjustment =
      Number(getValues('regularRepaymentAdjustment')) < 0 || Number(getValues('regularRepaymentAdjustment')) > 0;

    return !!results?.regularPayment && !existingRegularRepaymentAdjustment;
  }, [getValues, results?.regularPayment]);

  useEffect(() => {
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
          balloon,
          brokerage,
          paymentTerms,
        },
        { name, type }
      ) => {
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

        if (paymentFrequency === 'Structured' && estimatedSettlementDate && term && paymentTerms) {
          setStructuredPayments({
            estimatedSettlementDate,
            term,
            paymentTerms,
          });
        }
      }
    );

    return () => formWatch.unsubscribe();
  }, [setValue, watch]);

  return (
    <PageContainer size={'xl'} disableGutters={false} {...rest}>
      <PageHeader {...pageHeaderProps}>
        <NavigationBack
          onClick={() => (window.location.href = `/v2/applications/${application}/loan-details`)}
          label={'Deal Enablement'}
        />

        <PageTitle title="Loan Calculator" actions={pageActions} />
      </PageHeader>

      <PageContent isLoading={storedCalculatorIsFetching}>
        <Alert severity="info" sx={{ marginBottom: 2 }}>
          Please note this tool is in pilot release, changes in the loan calculator below will not update the
          application. For more information please reach out to your BSM.
        </Alert>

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
                    trigger={trigger}
                    setValue={setValue}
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
                  <AmortisationCalculatorBrokerage control={control} type={type} trigger={trigger} />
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
                  control={control}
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
                  onEditRegularRepayment={open}
                  showError={isError}
                  showRegularRepaymentAdjustment={showRegularRepaymentAdjustment}
                  errorMessage={isError ? t('serverError', { ns: 'amortisationCalculator' }) : undefined}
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
                              placeholder={'0'}
                            />
                          </TableCell>
                          <TableCell>
                            <FormControlLabel
                              label={'Plus regular repayment'}
                              control={
                                <CheckboxField control={structuredPaymentsControl} name={'plusRegularPayment'} />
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
              control={control}
              onClick={handleCalculate}
              isLoading={isFetching}
              showError={isError}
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
                    {results?.shouldDisplayRemainingPrincipal && (
                      <TableCell align={'right'} sx={{ minWidth: 180 }}>
                        Remaining Principal
                      </TableCell>
                    )}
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
                      {results?.shouldDisplayRemainingPrincipal && (
                        <TableCell align={'right'}>{row.remainingPrincipal.currency}</TableCell>
                      )}
                      <TableCell align={'right'}>{row.runningBalance.currency}</TableCell>
                    </StyledTableRow>
                  ))}
                </TableBody>
              </Table>
            </TableContainer>
          </Stack>
        )}
      </PageContent>

      <AmortisationCalculatorRepaymentRoundingDialog
        repayment={Number(
          (type === AmortisationCalculatorType.LeaseNovatedLease
            ? results?.repaymentExGst.value
            : results?.regularPayment.value) ?? 0
        )}
        regularRepaymentAdjustment={storedCalculator?.regularRepaymentAdjustment || '0'}
        onClose={close}
        onSave={handleSetAdjustment}
        open={isOpen}
      />

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => (window.location.href = `/applications/${application}/loan-details`),
        }}
      />
    </PageContainer>
  );
};
