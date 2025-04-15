import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Stack } from '@mui/material';
import {
  CalculatorsEnumsCalculatorType,
  CalculatorsStructuredPaymentsEnumsPaymentFrequency,
  EnumsFinancialMethod,
  NodifiEnumValuesPaymentTerm,
} from '@nodifi/types';
import { useCallback, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  AmortisationCalculator as AmortisationCalculatorComponent,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SplitButton,
} from '../components';
import { ProductType, fromApplicationProductType } from '../constants';
import {
  useAmortisationCalculator,
  useApplication,
  useDownloadAmortisationCalculator,
  useDownloadRepaymentSchedule,
  useGetAmortisationCalculator,
  useStoreAmortisationCalculator,
  useStructuredPaymentPeriods,
  useUpdateLoanDetails,
} from '../hooks';
import { StructuredPaymentPeriodsRequest } from '../hooks/AmortisationCalculator/useStructuredPaymentPeriods';
import { useNotifications } from '../providers';
import { AmortisationCalculatorFormSchemaType, amortisationCalculatorFormSchema } from '../schemas';

const defaultFormValues = {
  name: 'Loan Calculator',
  type: ProductType.ChattelMortgageSSA,
  estimatedSettlementDate: new Date(),
  purchaseAmount: '',
  cashDeposit: '',
  tradeInAmount: '',
  payoutAmount: '',
  financedPolicies: '',
  paymentTerms: NodifiEnumValuesPaymentTerm.InAdvance,
  term: '60',
  lender: null,
  otherLenderName: '',
  paymentFrequency: CalculatorsStructuredPaymentsEnumsPaymentFrequency.Monthly,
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
  originationFee: '',
  originationFeeFinanced: false,
  lenderRebate: '',
  establishmentFee: '',
  establishmentFeeFinanced: false,
  riskFee: '',
  riskFeeFinanced: false,
  ppsrFee: '',
  ppsrFeeFinanced: false,
  otherBankFees: '',
  otherBankFeesFinanced: false,
  monthlyFee: '',
  financedFees: '',
  upfrontFees: '',
  brokerage: {
    method: EnumsFinancialMethod.Dollar,
    amount: '',
    percentage: '',
  },
  regularRepaymentAdjustment: '',
  itcApplies: false,
  structuredPayments: [],
  notes: '',
};

export const AmortisationCalculator = () => {
  const { application } = useParams();
  const [formData, setFormData] = useState<AmortisationCalculatorFormSchemaType>();
  const [structuredPayments, setStructuredPayments] = useState<StructuredPaymentPeriodsRequest>();
  const { mutate: storeAmortisationCalculator, isLoading: storeAmortisationCalculatorIsLoading } =
    useStoreAmortisationCalculator();
  const { data: calculatedResults, isFetching, isError } = useAmortisationCalculator(formData);
  const { mutate: downloadCsv } = useDownloadAmortisationCalculator();
  const { mutate: downloadPdf } = useDownloadRepaymentSchedule();
  const { mutate: updateLoanDetails, isLoading: updateLoanDetailsIsLoading } = useUpdateLoanDetails();
  const { data: structuredPaymentPeriods } = useStructuredPaymentPeriods(structuredPayments);
  const {
    data: storedCalculator,
    isSuccess: storedCalculatorIsSuccess,
    isError: storedCalculatorIsError,
    isFetching: storedCalculatorIsFetching,
  } = useGetAmortisationCalculator(application);
  const { data: applicationData, isSuccess: isApplicationSuccess } = useApplication(application);
  const [splitLoader, setSplitLoader] = useState(false);
  const { addNotification } = useNotifications();
  const navigate = useNavigate();

  const methods = useForm<AmortisationCalculatorFormSchemaType>({
    resolver: zodResolver(amortisationCalculatorFormSchema),
    mode: 'onBlur',
    defaultValues: defaultFormValues,
    ...(storedCalculatorIsError &&
      isApplicationSuccess && {
        values: {
          ...defaultFormValues,
          type: fromApplicationProductType(applicationData.productType ?? ProductType.ChattelMortgageSSA),
          loanReason: applicationData.loan?.personalLoanReason ?? '',
        },
      }),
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
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, reset]);

  const handleExportCsv = useCallback(async () => {
    if (!application) {
      return addNotification({ title: 'Application ID is required', severity: 'error' });
    }

    setSplitLoader(true);
    storeAmortisationCalculator(
      {
        application,
        type: CalculatorsEnumsCalculatorType.AmortisationCalculator,
        input: getValues(),
      },
      {
        onSuccess: () =>
          downloadCsv(
            { application },
            {
              onSettled: () => setSplitLoader(false),
              onError: () => addNotification({ title: 'Failed to download CSV', severity: 'error' }),
            }
          ),
        onError: () => {
          setSplitLoader(false);
          addNotification({ title: 'Failed to save loan calculator', severity: 'error' });
        },
      }
    );
  }, [addNotification, application, downloadCsv, getValues, setSplitLoader, storeAmortisationCalculator]);

  const handleExportPdf = useCallback(async () => {
    if (!application) {
      return addNotification({ title: 'Application ID is required', severity: 'error' });
    }

    setSplitLoader(true);
    storeAmortisationCalculator(
      {
        application,
        type: CalculatorsEnumsCalculatorType.AmortisationCalculator,
        input: getValues(),
      },
      {
        onSuccess: () =>
          downloadPdf(
            { application },
            {
              onSettled: () => setSplitLoader(false),
              onError: () => addNotification({ title: 'Failed to download PDF', severity: 'error' }),
            }
          ),
        onError: () => {
          setSplitLoader(false);
          addNotification({
            title: 'Failed to save loan calculator',
            severity: 'error',
          });
        },
      }
    );
  }, [addNotification, application, downloadPdf, getValues, setSplitLoader, storeAmortisationCalculator]);

  const handleUpdateLoanDetails = useCallback(async () => {
    if (!application) {
      return addNotification({ title: 'Application ID is required', severity: 'error' });
    }

    handleSubmit(
      (data) => {
        updateLoanDetails(
          { application, data },
          {
            onSuccess: () => addNotification({ title: 'Updated loan details', severity: 'success' }),
            onError: () => addNotification({ title: 'Failed to update loan details', severity: 'error' }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [addNotification, application, handleSubmit, updateLoanDetails]);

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
        (errors) => console.error('Form errors: ', errors)
      )();
    },
    [handleSave, handleSubmit, reset, setValue]
  );

  const exportSubActions = useMemo(
    () => [
      {
        title: 'Export PDF',
        onClick: handleExportPdf,
      },
    ],
    [handleExportPdf]
  );

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <NavigationBack onClick={() => navigate(-1)} label={'Application Summary'} />

        <PageTitle
          title={'Loan Calculator'}
          actions={
            <Stack direction={'row'} spacing={1}>
              <SplitButton
                variant={'light'}
                buttonText={'Export CSV'}
                buttonProps={{
                  onClick: handleExportCsv,
                  loading: splitLoader,
                }}
                actions={exportSubActions}
                sx={{ alignSelf: 'start' }}
              />

              <Button onClick={handleUpdateLoanDetails} loading={updateLoanDetailsIsLoading} variant={'contained'}>
                Update Loan Details
              </Button>
            </Stack>
          }
        />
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
          buttonProps: {
            loading: storeAmortisationCalculatorIsLoading && !splitLoader,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(-1),
        }}
      />
    </PageContainer>
  );
};
