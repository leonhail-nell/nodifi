import { zodResolver } from '@hookform/resolvers/zod';
import { LoadingButton } from '@mui/lab';
import { Stack } from '@mui/material';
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
} from '../../components';
import { AmortisationCalculatorDefaultFormValues } from '../../constants';
import {
  useAmortisationCalculator,
  useCreateLoanCalculator,
  useDownloadLoanCalculatorCsv,
  useGetLoanCalculator,
  useSaveLoanCalculator,
  useStructuredPaymentPeriods,
} from '../../hooks';
import { StructuredPaymentPeriodsRequest } from '../../hooks/AmortisationCalculator/useStructuredPaymentPeriods';
import { useNotifications } from '../../providers';
import { amortisationCalculatorFormSchema, AmortisationCalculatorFormSchemaType } from '../../schemas';

export const EditQuoteLoanCalculator = () => {
  const { id } = useParams();
  const [formData, setFormData] = useState<AmortisationCalculatorFormSchemaType>();
  const [structuredPayments, setStructuredPayments] = useState<StructuredPaymentPeriodsRequest>();
  const { mutate: createLoanCalculator, isLoading: storeAmortisationCalculatorIsLoading } = useCreateLoanCalculator();
  const { mutate: saveLoanCalculator, isLoading: updateAmortisationCalculatorIsLoading } = useSaveLoanCalculator();
  const { data: calculatedResults, isFetching, isError } = useAmortisationCalculator(formData);
  const { data: structuredPaymentPeriods } = useStructuredPaymentPeriods(structuredPayments);
  const {
    data: storedCalculator,
    isSuccess: storedCalculatorIsSuccess,
    isError: storedCalculatorIsError,
    isFetching: storedCalculatorIsFetching,
  } = useGetLoanCalculator(id);
  const { addNotification } = useNotifications();
  const { mutate: downloadCsv, isLoading: downloadCalculatorIsLoading } = useDownloadLoanCalculatorCsv();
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
  const { setValue, reset, handleSubmit, getValues } = methods;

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

  const results = calculatedResults || storedCalculator?.results;

  const handleSave = useCallback(() => {
    if (!id) {
      createLoanCalculator(
        {
          input: getValues(),
        },
        {
          onSuccess: (data) => {
            navigate(`../loan-calculators/${data.id}`);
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
    [handleSubmit, handleSave, reset, setValue]
  );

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
            navigate(`../loan-calculators/${data.id}`);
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
        <NavigationBack onClick={() => navigate('../')} label={'Quotes'} />

        <PageTitle
          title={'Loan Calculator'}
          actions={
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
          onSetRegularRepayment={handleSetRegularRepayment}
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
          onClick: () => navigate('../'),
        }}
      />
    </PageContainer>
  );
};
