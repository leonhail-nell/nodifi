import {
  ApplicationQuotePreferencesAndPriorities,
  ApplicationQuoteSetPreferencesDrawer,
  ApplicationQuoteUpdateLoanDetailsDrawer,
  DeleteDialog,
  GenerateQuotePdfDrawerProps,
  GroupItem,
  LenderKnowledgeDrawer,
  NavigationBack,
  PageActions,
  PageContainer,
  PageContent,
  PageHeader,
  PageLoader,
  PageTitle,
  QuoteResults,
  QuoteResultsTableData,
  SelectedApplicationQuote,
} from '@/components';
import { BrokerageMethods, Modal } from '@/constants';
import {
  useApplication,
  useApplicationQuote,
  useDeleteApplicationQuote,
  useEditQuote,
  useGenerateQuotePdf,
  useGetQuote,
  useLenderResources,
  useModal,
  useRunQuote,
} from '@/hooks';
import { useNotifications } from '@/providers';
import { QuoteFormSchemaType, quoteFormSchema } from '@/schemas';
import {
  EnablementEnumsComplianceDocumentType,
  NodifiBrokerBibleEnumsApplicantType,
  NodifiBrokerBibleEnumsLoanType,
  TypeOfEnumsLenderSlug,
} from '@/types/enums';
import { getServerError, isLender, parseLenders, transformQuoteForMutation } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/Delete';
import Description from '@mui/icons-material/Description';
import ErrorOutline from '@mui/icons-material/ErrorOutline';
import { Alert, AlertTitle, Box, Stack, TextField, Typography } from '@mui/material';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const EditLenderComparison = () => {
  const { application: applicationId, quote: id } = useParams();
  const { data: application } = useApplication(applicationId);
  const { data: lenderResources } = useLenderResources({
    type: 'knowledge',
    loanType: NodifiBrokerBibleEnumsLoanType.Secured,
    applicantType: application?.isCommercial
      ? NodifiBrokerBibleEnumsApplicantType.Commercial
      : NodifiBrokerBibleEnumsApplicantType.Consumer,
  });
  const { data: applicationQuote, isSuccess: isApplicationQuoteSuccess } = useApplicationQuote(applicationId, id, {
    useErrorBoundary: true,
  });
  const {
    data: quote,
    isSuccess,
    isLoading: isLoadingQuote,
  } = useGetQuote(applicationQuote?.lenderComparison?.id, {
    useErrorBoundary: true,
  });

  const { mutateAsync: editQuote, isLoading: isEditQuoteLoading } = useEditQuote();
  const { mutate: generateQuotePdf, isLoading: isGeneratingPdf } = useGenerateQuotePdf();
  const { mutate: deleteApplicationQuote, isLoading: isDeletingApplicationQuote } = useDeleteApplicationQuote();
  const [openDeleteModal, closeDeleteModal, isOpen] = useModal(Modal.DeleteDialog);
  const [openPdfModal] = useModal(Modal.QuoteResultsGenerateQuotePdf);
  const [openPreferencesModal] = useModal(Modal.ApplicationQuotePreferencesDrawer);
  const [openLenderKnowledge] = useModal(Modal.QuoteResultsLenderKnowledge);
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [error, setError] = useState('');
  const [formState, setFormState] = useState<QuoteFormSchemaType | undefined>();
  const [selectedLenderKnowledge, setSelectedLenderKnowledge] = useState<GroupItem>();
  const {
    data: statelessQuote,
    isFetching: isLoadingStatelessQuote,
    error: statelessQuoteError,
  } = useRunQuote(formState);
  const [lender, setLender] = useState<TypeOfEnumsLenderSlug | null>(null);
  const [selectedQuote, setQuote] = useState<SelectedApplicationQuote | null>(null);
  const [openUpdateLoanDetailsDrawer] = useModal(Modal.QuoteUpdateLoanDetailsDrawer);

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
  const paymentTerms = watch('loanRequirements.paymentTerms');

  const parsedLenders = useMemo(
    () =>
      parseLenders({
        lenders: lenderResources?.data,
        loanType: NodifiBrokerBibleEnumsLoanType.Secured,
        applicantType: application?.isCommercial
          ? NodifiBrokerBibleEnumsApplicantType.Commercial
          : NodifiBrokerBibleEnumsApplicantType.Consumer,
      }),
    [lenderResources, application]
  );

  const handleDelete = useCallback(() => {
    if (application === undefined || id === undefined) {
      addNotification({
        severity: 'error',
        description: 'Failed to delete lender comparison.',
      });

      return;
    }

    deleteApplicationQuote(
      {
        application: application.id,
        applicationQuote: id,
      },
      {
        onSuccess: () => navigate('../'),
        onError: () => {
          closeDeleteModal();
          addNotification({
            severity: 'error',
            description: 'Failed to delete lender comparison.',
          });
        },
      }
    );
  }, [application, id, deleteApplicationQuote, addNotification, closeDeleteModal, navigate]);

  const handleSave = useCallback(() => {
    if (!quote?.id) {
      addNotification({
        severity: 'error',
        description: 'Failed to save lender comparison.',
      });

      return;
    }

    setError('');

    editQuote(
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

  const handleDrawerSave = useCallback(
    (onSuccess?: () => void) => {
      if (!quote?.id) {
        addNotification({
          severity: 'error',
          description: 'Failed to save lender comparison.',
        });

        return;
      }

      setError('');

      editQuote(
        {
          ...transformQuoteForMutation({
            ...(formState || quote),
            id: quote.id,
          }),
          name: quoteName,
        },
        {
          onSuccess,
          onError: () =>
            addNotification({
              title: 'Failed to save loan calculator',
              severity: 'error',
            }),
        }
      );
    },
    [addNotification, editQuote, formState, quote, quoteName]
  );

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

  const handleClickRowResult = useCallback(
    (row: QuoteResultsTableData) => {
      if (!!application?.applicationUserContext?.isEditApplicationDisabled) {
        addNotification({
          severity: 'warning',
          description: 'Unable to set the lender while application disabled.',
        });
        return;
      }

      if (!isLender(row.lender)) {
        addNotification({
          severity: 'error',
          description: 'This lender is not supported.',
        });

        return;
      }

      setLender(row.lender);
      setQuote({
        ...row,
        paymentTerms: paymentTerms,
      });

      if (application?.isCommercial) {
        openUpdateLoanDetailsDrawer();

        return;
      }

      openPreferencesModal();
    },
    [
      addNotification,
      application?.applicationUserContext?.isEditApplicationDisabled,
      application?.isCommercial,
      openPreferencesModal,
      openUpdateLoanDetailsDrawer,
      paymentTerms,
    ]
  );

  const handleClickRowIcon = useCallback(
    (row: QuoteResultsTableData) => {
      const filteredLenders = parsedLenders.find((lender) =>
        row.lenderAlgoSlug.replace(/-/g, '').includes(lender.name.toLowerCase().replace(/ /g, ''))
      );

      if (filteredLenders) {
        setSelectedLenderKnowledge(filteredLenders);
        openLenderKnowledge();
      }
    },
    [parsedLenders, openLenderKnowledge, setSelectedLenderKnowledge]
  );

  if (!isSuccess || !isApplicationQuoteSuccess) {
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
            {application?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid && (
              <ApplicationQuotePreferencesAndPriorities applicationQuote={applicationQuote} />
            )}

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
              onClickResult={handleClickRowResult}
              onClickRowIcon={handleClickRowIcon}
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
        isLoading={isDeletingApplicationQuote}
        onDelete={handleDelete}
        onClose={() => closeDeleteModal()}
        onCancel={() => closeDeleteModal()}
      />

      <ApplicationQuoteSetPreferencesDrawer
        lender={lender}
        selectedQuote={selectedQuote}
        preferenceFor={
          application?.complianceDocumentType === EnablementEnumsComplianceDocumentType.Bid ? 'bid' : 'cpdd'
        }
        onSave={handleDrawerSave}
      />

      <ApplicationQuoteUpdateLoanDetailsDrawer lender={lender} onSave={handleDrawerSave} />
      <LenderKnowledgeDrawer selectedLenderKnowledge={selectedLenderKnowledge} />
    </PageContainer>
  );
};
