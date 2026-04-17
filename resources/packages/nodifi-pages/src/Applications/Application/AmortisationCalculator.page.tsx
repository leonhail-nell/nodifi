import { zodResolver } from '@hookform/resolvers/zod';
import { Button, Stack } from '@mui/material';
import { CalculatorsEnumsCalculatorType, EnumsApplicationsProductType } from '@nodifi/types';
import {
  AmortisationCalculator as AmortisationCalculatorComponent,
  AmortisationCalculatorDefaultFormValues,
  AmortisationCalculatorFormSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  SplitButton,
  amortisationCalculatorFormSchema,
  fromApplicationProductType,
  useAmortisationCalculator,
  useApplication,
  useDownloadAmortisationCalculator,
  useDownloadRepaymentSchedule,
  useGetAmortisationCalculator,
  useNotifications,
  useStoreAmortisationCalculator,
  useStructuredPaymentPeriods,
  useUpdateLoanDetails,
} from '@nodifi/ui';
import { StructuredPaymentPeriodsRequest } from '@nodifi/ui/src/hooks/AmortisationCalculator/useStructuredPaymentPeriods';
import { useCallback, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const AmortisationCalculator = () => {
  const { application } = useParams();
  const [formData, setFormData] = useState<AmortisationCalculatorFormSchemaType>();
  const [structuredPayments, setStructuredPayments] = useState<StructuredPaymentPeriodsRequest>();
  const { mutate: storeAmortisationCalculator, isPending: storeAmortisationCalculatorIsLoading } =
    useStoreAmortisationCalculator();
  const { data: calculatedResults, isFetching, isError } = useAmortisationCalculator(formData);
  const { mutate: downloadCsv } = useDownloadAmortisationCalculator();
  const { mutate: downloadPdf } = useDownloadRepaymentSchedule();
  const { mutate: updateLoanDetails, isPending: updateLoanDetailsIsLoading } = useUpdateLoanDetails();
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
    defaultValues: AmortisationCalculatorDefaultFormValues,
    ...(storedCalculatorIsError &&
      isApplicationSuccess && {
        values: {
          ...AmortisationCalculatorDefaultFormValues,
          type: fromApplicationProductType(
            applicationData.productType ?? EnumsApplicationsProductType.ChattelMortgageSSA
          ),
          loanReason: applicationData.loan?.personalLoanReason ?? '',
        },
      }),
    ...(storedCalculatorIsSuccess && { values: storedCalculator }),
  });
  const { reset, handleSubmit, getValues } = methods;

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
        setFormData(data);
        reset(data, { keepValues: false });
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
        <PageTitle
          startAdornment={<NavigationBack onClick={() => navigate(-1)} label={'Application Summary'} />}
          title={'Loan Calculator'}
          endAdornment={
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

export default AmortisationCalculator;
