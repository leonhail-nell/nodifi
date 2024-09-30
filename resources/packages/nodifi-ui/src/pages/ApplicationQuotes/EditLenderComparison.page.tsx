import {
  ApplicationQuotePreferencesAndPriorities,
  DeleteDialog,
  GenerateQuotePdfDrawerProps,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  QuoteResults,
} from '@/components';
import { BrokerageMethods, Modal } from '@/constants';
import { useEditQuote, useGenerateQuotePdf, useGetQuote, useModal, useRunQuote } from '@/hooks';
import { useNotifications } from '@/providers';
import { QuoteFormSchemaType, quoteFormSchema } from '@/schemas';
import { getServerError, transformQuoteForMutation } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Delete, Description, ErrorOutline } from '@mui/icons-material';
import { Alert, AlertTitle, Box, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useEffect, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate } from 'react-router-dom';

export const EditLenderComparison = () => {
  // TODO: This will be used to retrieve the quote. It needs to be replaced
  // with something like "useGetApplicationQuote".
  const {
    data: quote,
    isSuccess,
    isLoading: isLoadingQuote,
  } = useGetQuote('1234', {
    useErrorBoundary: true,
  });

  const { mutateAsync: editQuote, isLoading: isEditQuoteLoading } = useEditQuote();
  const { mutate: generateQuotePdf, isLoading: isGeneratingPdf } = useGenerateQuotePdf();
  const [openDeleteModal, closeDeleteModal, isOpen] = useModal(Modal.DeleteDialog);
  const [openPdfModal] = useModal(Modal.QuoteResultsGenerateQuotePdf);
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [error, setError] = useState('');
  const [formState, setFormState] = useState<QuoteFormSchemaType | undefined>();
  const {
    data: statelessQuote,
    isFetching: isLoadingStatelessQuote,
    error: statelessQuoteError,
  } = useRunQuote(formState);

  useEffect(() => {
    setError(getServerError(statelessQuoteError));
  }, [setError, statelessQuoteError]);

  const methods = useForm<QuoteFormSchemaType, QuoteFormSchemaType>({
    resolver: zodResolver(quoteFormSchema),
    defaultValues: {
      type: undefined,
      assetInformation: {
        assetType: undefined,
        assetSubtype: undefined,
        electricVehicle: undefined,
        vendorType: undefined,
        assetCondition: undefined,
        vehicleKnown: undefined,
        assetNvic: undefined,
        yearOfManufacture: undefined,
      },
      loanRequirements: {
        purchasePrice: '',
        cashDeposit: '0',
        tradeInValue: '0',
        payoutAmount: '0',
        requiredLoanAmount: '',
        balloonMethod: '$',
        balloon: '0',
        preferredLoanTerm: undefined,
        paymentTerms: undefined,
      },
      applicantSituation: {
        dateOfBirth: undefined,
        employmentType: undefined,
        residentialStatus: undefined,
        hasInvestmentProperty: undefined,
        creditDefaults: undefined,
        bankruptcyClaimed: undefined,
        hasCreditScore: undefined,
        creditScore: '',
      },
      applicantSituationCommercial: {
        incomeVerificationMethod: undefined,
        abnRegisteredDate: undefined,
        gstRegistrationDate: undefined,
        employmentType: undefined,
        isGstRegistered: undefined,
        residentialStatus: undefined,
        hasInvestmentProperty: undefined,
        creditDefaults: undefined,
        bankruptcyClaimed: undefined,
        hasCreditScore: undefined,
        creditScore: '',
      },
      quoteCustomisation: {
        originationFee: '',
        customerRateReduction: '',
        preferredRate: '0',
        brokerageMethod: BrokerageMethods.dollar,
        brokerageAmount: '',
      },
    },
    values: quote,
    mode: 'onChange',
  });
  const { register, watch } = methods;

  const quoteName = watch('templateDetails.name');

  const handleDelete = useCallback(() => {
    console.log('Delete lender comparison.');
    closeDeleteModal();
  }, [closeDeleteModal]);

  const handleSave = useCallback(async () => {
    if (!quote?.id) return;

    setError('');

    await editQuote(
      {
        ...transformQuoteForMutation({
          ...(formState || quote),
          id: quote.id,
        }),
        name: quoteName,
      },
      {
        onSuccess: () => {
          addNotification({
            title: 'Lender comparison saved.',
            severity: 'success',
          });

          navigate('..');
        },
        onError: (data) => {
          addNotification({
            title: 'Failed to save lender comparison.',
            severity: 'error',
          });
          setError(getServerError(data));
        },
      }
    );
  }, [editQuote, quote, navigate, addNotification, formState, quoteName]);

  const handleGeneratePdf: GenerateQuotePdfDrawerProps['onSave'] = useCallback(
    async (lenders: string[], _name, quoteId, data) => {
      if (data && quoteId) {
        setError('');

        await editQuote(
          {
            ...transformQuoteForMutation({
              ...data,
              id: quoteId,
            }),
            name: quoteName,
          },
          {
            onError: (data) => {
              addNotification({
                title: 'Failed to save lender comparison.',
                severity: 'error',
              });
              setError(getServerError(data));
            },
          }
        );

        generateQuotePdf(
          { id: quoteId, lenders },
          {
            onError: (data) =>
              addNotification({
                title: 'Failed to generate lender comparison PDF.',
                description: getServerError(data) ?? 'An unknown error occurred.',
                severity: 'error',
              }),
          }
        );
      }
    },
    [generateQuotePdf, editQuote, addNotification, setError, quoteName]
  );

  const handleChange = useCallback(
    (quote: QuoteFormSchemaType) => {
      setFormState(quote);
    },
    [setFormState]
  );

  if (!isSuccess) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer sx={{ paddingX: 2 }}>
      <PageHeader>
        <NavigationBack label="Quotes" to=".." />
        <PageTitle
          title="Lender Comparison"
          actions={[
            {
              label: 'PDF',
              onClick: () => openPdfModal(),
              icon: Description,
              disabled: isEditQuoteLoading || isGeneratingPdf,
            },
          ]}
        ></PageTitle>
      </PageHeader>
      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            <ApplicationQuotePreferencesAndPriorities />

            <Box paddingY={1} sx={{ borderTop: 1, borderBottom: 1, borderColor: 'divider' }}>
              <Stack direction="row" alignItems="center">
                <Typography width={200} variant="h4">
                  Name
                </Typography>
                <TextField {...register('templateDetails.name')} sx={{ flexGrow: 1 }} />
              </Stack>
            </Box>

            {error && (
              <Alert severity="error" icon={<ErrorOutline />}>
                <AlertTitle>Unable to Retrieve Quote</AlertTitle>
                <Typography>{error}</Typography>
              </Alert>
            )}

            <QuoteResults
              isApplicationQuote
              quote={formState || quote}
              results={statelessQuote?.results || quote.results}
              isLoading={isLoadingQuote || isLoadingStatelessQuote}
              isForBusiness={quote.type === 'business'}
              onChange={handleChange}
              generateQuotePdfDrawerProps={{ onSave: handleGeneratePdf }}
              saveQuoteDrawerProps={{ onSave: () => {} }}
              saveAsQuoteDrawerProps={{ onSave: () => {} }}
            />
          </Stack>
        </FormProvider>
      </PageContent>
      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: isEditQuoteLoading || isGeneratingPdf,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('..'),
          buttonProps: {
            disabled: isEditQuoteLoading || isGeneratingPdf,
          },
        }}
        tertiaryAction={{
          text: 'Delete',
          onClick: openDeleteModal,
          buttonProps: {
            variant: 'text',
            color: 'error',
            disabled: isEditQuoteLoading || isGeneratingPdf,
          },
          icon: Delete,
        }}
      />
      <DeleteDialog
        title="Delete"
        open={!!isOpen}
        description="Are you sure you want to delete this lender comparison?"
        onDelete={handleDelete}
        onClose={() => closeDeleteModal()}
        onCancel={() => closeDeleteModal()}
      />
    </PageContainer>
  );
};
