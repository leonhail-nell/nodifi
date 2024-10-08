import {
  AmortisationCalculator as AmortisationCalculatorComponent,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  PageTitleProps,
} from '@/components';
import { AmortisationCalculatorType } from '@/constants';
import {
  StructuredPaymentPeriodsRequest,
  useAmortisationCalculator,
  useDownloadAmortisationCalculator,
  useGetAmortisationCalculator,
  useStoreAmortisationCalculator,
  useStructuredPaymentPeriods,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { AmortisationCalculatorFormSchemaType, amortisationCalculatorFormSchema } from '@/schemas';
import { CalculatorsEnumsCalculatorType, EnumsFinancialMethod } from '@/types/enums';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const AmortisationCalculator = () => {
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
  const navigate = useNavigate();

  const methods = useForm<AmortisationCalculatorFormSchemaType>({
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
  const { setValue, reset, handleSubmit, getValues } = methods;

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

  const handleSetRegularRepayment = useCallback(
    (regularRepayment: string) => {
      setValue('regularRepaymentAdjustment', regularRepayment);

      handleSubmit(
        (data) => {
          setFormData(data);
          handleSave();
          reset(data, { keepValues: false });
        },
        (errors) => console.warn('Form errors:', errors)
      )();
    },
    [handleSave, handleSubmit, reset, setValue]
  );

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack onClick={() => navigate(-1)} label={'Deal Enablement'} />

        <PageTitle title="Loan Calculator" actions={pageActions} />
      </PageHeader>

      <PageContent isLoading={storedCalculatorIsFetching}>
        <AmortisationCalculatorComponent
          results={results}
          onCalculate={handleCalculate}
          onSetRegularRepayment={handleSetRegularRepayment}
          onSetStructuredPayments={(d) => setStructuredPayments(d)}
          structuredPaymentPeriods={structuredPaymentPeriods}
          isFetching={isFetching}
          isError={isError}
          {...methods}
        />
      </PageContent>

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
