import { zodResolver } from '@hookform/resolvers/zod';
import { LoadingButton } from '@mui/lab';
import { Stack } from '@mui/material';
import { quotes as paths } from '@nodifi/paths/shared/quotes.paths';
import {
  AmortisationCalculator as AmortisationCalculatorComponent,
  AmortisationCalculatorDefaultFormValues,
  amortisationCalculatorFormSchema,
  AmortisationCalculatorFormSchemaType,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageTitle,
  useAmortisationCalculator,
  useCreateLoanCalculator,
  useDownloadLoanCalculatorCsv,
  useGetLoanCalculator,
  useNotifications,
  useSaveLoanCalculator,
  useStructuredPaymentPeriods,
} from '@nodifi/ui';
import { StructuredPaymentPeriodsRequest } from '@nodifi/ui/src/hooks/AmortisationCalculator/useStructuredPaymentPeriods';
import { useCallback, useMemo, useState } from 'react';
import { useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router';

const EditQuoteLoanCalculator = () => {
  const { id } = useParams();
  const [formData, setFormData] = useState<AmortisationCalculatorFormSchemaType>();
  const [structuredPayments, setStructuredPayments] = useState<StructuredPaymentPeriodsRequest>();
  const { mutate: createLoanCalculator, isPending: storeAmortisationCalculatorIsLoading } = useCreateLoanCalculator();
  const { mutate: saveLoanCalculator, isPending: updateAmortisationCalculatorIsLoading } = useSaveLoanCalculator();
  const { data: calculatedResults, isFetching, isError } = useAmortisationCalculator(formData);
  const { data: structuredPaymentPeriods } = useStructuredPaymentPeriods(structuredPayments);
  const {
    data: storedCalculator,
    isSuccess: storedCalculatorIsSuccess,
    isError: storedCalculatorIsError,
    isFetching: storedCalculatorIsFetching,
  } = useGetLoanCalculator(id);
  const { addNotification } = useNotifications();
  const { mutate: downloadCsv, isPending: downloadCalculatorIsLoading } = useDownloadLoanCalculatorCsv();
  const navigate = useNavigate();

  const methods = useForm<AmortisationCalculatorFormSchemaType>({
    resolver: zodResolver(amortisationCalculatorFormSchema),
    mode: 'onBlur',
    defaultValues: {
      ...AmortisationCalculatorDefaultFormValues,
      ...{
        originationFeeFinanced: true,
        establishmentFeeFinanced: true,
        riskFeeFinanced: true,
        ppsrFeeFinanced: true,
        otherBankFeesFinanced: true,
      },
    },
    ...(storedCalculatorIsError && {
      values: AmortisationCalculatorDefaultFormValues,
    }),
    ...(storedCalculatorIsSuccess && { values: storedCalculator }),
  });
  const { reset, handleSubmit, getValues } = methods;

  const isLoading = useMemo(
    () =>
      updateAmortisationCalculatorIsLoading ||
      storeAmortisationCalculatorIsLoading ||
      downloadCalculatorIsLoading ||
      storedCalculatorIsFetching,
    [
      updateAmortisationCalculatorIsLoading,
      storeAmortisationCalculatorIsLoading,
      downloadCalculatorIsLoading,
      storedCalculatorIsFetching,
    ]
  );

  const handleCalculate = useCallback(() => {
    handleSubmit(
      (data) => {
        setFormData(data);
        reset(data, { keepValues: false });
      },
      (errors) => console.error('Form errors: ', errors)
    )();
  }, [handleSubmit, reset]);

  const results = calculatedResults || storedCalculator?.results;

  const handleSave = useCallback(() => {
    if (!id) {
      createLoanCalculator(
        {
          input: getValues(),
        },
        {
          onSuccess: (data) => {
            navigate(paths.quotes.loanCalculators.calculator.href(data.id));
            addNotification({
              title: 'Saved loan calculator',
              severity: 'success',
            });
          },
          onError: () =>
            addNotification({
              title: 'Failed to save loan calculator',
              severity: 'error',
            }),
        }
      );

      return;
    }

    saveLoanCalculator(
      {
        calculator: id,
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
  }, [addNotification, id, getValues, saveLoanCalculator, createLoanCalculator, navigate]);

  const handleExportCsv = useCallback(() => {
    if (!id) {
      createLoanCalculator(
        {
          input: getValues(),
        },
        {
          onSuccess: (data) => {
            downloadCsv(
              { calculator: data?.id },
              {
                onError: () => addNotification({ title: 'Failed to download CSV', severity: 'error' }),
              }
            );
            navigate(paths.quotes.loanCalculators.calculator.href(data.id));
          },
          onError: () =>
            addNotification({
              title: 'Failed to save loan calculator',
              severity: 'error',
            }),
        }
      );

      return;
    }

    downloadCsv(
      { calculator: id },
      {
        onError: () => addNotification({ title: 'Failed to download CSV', severity: 'error' }),
      }
    );
  }, [downloadCsv, id, addNotification, createLoanCalculator, navigate, getValues]);

  return (
    <PageContainer size={'xl'} disableGutters={false}>
      <PageHeader>
        <PageTitle
          startAdornment={<NavigationBack to={paths.quotes.href()} label={'Quotes'} />}
          title={'Loan Calculator'}
          endAdornment={
            <Stack direction="row" spacing={1}>
              <LoadingButton
                data-testid={'exportCsv'}
                disabled={!results?.schedule}
                variant={'light'}
                color={'primary'}
                loading={isLoading}
                onClick={handleExportCsv}
              >
                Export CSV
              </LoadingButton>
            </Stack>
          }
        />
      </PageHeader>

      <PageContent isLoading={isLoading}>
        <AmortisationCalculatorComponent
          results={results}
          onCalculate={handleCalculate}
          onSetStructuredPayments={(d) => setStructuredPayments(d)}
          structuredPaymentPeriods={structuredPaymentPeriods}
          isFetching={isFetching}
          isError={isError}
          isQuoteCalculator
          isStandalone
          {...methods}
        />
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: isLoading,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate(paths.quotes.href()),
        }}
      />
    </PageContainer>
  );
};

export default EditQuoteLoanCalculator;
