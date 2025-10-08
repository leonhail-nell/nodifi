import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/Delete';
import { Stack } from '@mui/material';
import {
  EnablementEnumsComplianceDocumentType,
  EnumsApplicationsProductType,
  TypeOfEnumsLenderSlug,
} from '@nodifi/types';
import { getServerError, isLender } from '@nodifi/utils';
import currency from 'currency.js';
import { useCallback, useEffect, useMemo, useState } from 'react';
import { FormProvider, useForm, useWatch } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  ApplicationQuoteSetPreferencesDrawer,
  ApplicationQuoteUpdateLoanDetailsDrawer,
  DeleteDialog,
  GenerateQuotePdfDrawerProps,
  PageActions,
  PageContainer,
  PageContent,
  PageLoader,
  QuoteResults,
  QuoteResultsTableData,
} from '../../../../components';
import { EditPurchasesPromptDialog } from '../../../../components/Quotes/EditPurchasesPromptDialog.component';
import { LenderComparisonDefaultFormValues, Modal } from '../../../../constants';
import {
  useApplication,
  useApplicationQuote,
  useApplicationType,
  useDeleteApplicationQuote,
  useEditQuote,
  useGenerateQuotePdf,
  useGetQuote,
  useModal,
  useRunQuote,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { QuoteFormSchemaType, quoteFormSchema } from '../../../../schemas';
import { SelectedApplicationQuote } from '../../../../types';
import { transformQuoteForMutation } from '../../../../utils';

export const EditLenderComparison = () => {
  const { application: applicationId, quote: id } = useParams();
  const { data: application } = useApplication(applicationId);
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
  const [openPreferencesModal] = useModal(Modal.ApplicationQuotePreferencesDrawer);
  const { addNotification } = useNotifications();
  const navigate = useNavigate();
  const [error, setError] = useState('');
  const [formState, setFormState] = useState<QuoteFormSchemaType | undefined>();
  const {
    data: statelessQuote,
    isFetching: isLoadingStatelessQuote,
    error: statelessQuoteError,
  } = useRunQuote(formState);
  const [lender, setLender] = useState<TypeOfEnumsLenderSlug | null>(null);
  const [selectedQuote, setQuote] = useState<SelectedApplicationQuote | null>(null);
  const [openUpdateLoanDetailsDrawer] = useModal(Modal.QuoteUpdateLoanDetailsDrawer);
  const [, closeEditPurchasesPromptDialog, isEditPurchasesPromptDialogOpen] = useModal(Modal.EditPurchasesPromptDialog);

  useEffect(() => {
    setError(getServerError(statelessQuoteError));
  }, [setError, statelessQuoteError]);

  const methods = useForm<QuoteFormSchemaType, QuoteFormSchemaType>({
    resolver: zodResolver(quoteFormSchema),
    defaultValues: LenderComparisonDefaultFormValues,
    ...(isSuccess && { values: quote }),
    mode: 'onChange',
  });
  const { control } = methods;
  const [quoteName, paymentTerms, purchaseAmount, cashDeposit, tradeInAmount, payoutAmount, productType] = useWatch({
    control,
    name: [
      'templateDetails.name',
      'loanRequirements.paymentTerms',
      'loanRequirements.purchasePrice',
      'loanRequirements.cashDeposit',
      'loanRequirements.tradeInValue',
      'loanRequirements.payoutAmount',
      'type',
    ],
  });
  const { isIndividualForBusiness, isIndividualNotForBusiness, isBusiness } = useApplicationType();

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
        application: application.guid,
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
        type: formState?.type || EnumsApplicationsProductType.ConsumerLoan,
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
      formState?.type,
      openPreferencesModal,
      openUpdateLoanDetailsDrawer,
      paymentTerms,
    ]
  );

  const isLenderComparisonInvalid = useMemo(() => {
    return (
      (formState?.type === EnumsApplicationsProductType.ConsumerLoan && isBusiness) ||
      (formState?.type === EnumsApplicationsProductType.ConsumerLoan && isIndividualForBusiness) ||
      (formState?.type === EnumsApplicationsProductType.ChattelMortgageSSA && isIndividualNotForBusiness)
    );
  }, [formState?.type, isBusiness, isIndividualForBusiness, isIndividualNotForBusiness]);

  const amountRequired = useMemo(
    () => currency(Number(purchaseAmount) - Number(cashDeposit) - Number(tradeInAmount) + Number(payoutAmount)),
    [cashDeposit, payoutAmount, purchaseAmount, tradeInAmount]
  );

  const quotePurchaseValues = useMemo(() => {
    return {
      purchaseAmount: currency(Number(purchaseAmount)).format(),
      cashDeposit: currency(Number(cashDeposit)).format(),
      tradeInAmount: currency(Number(tradeInAmount)).format(),
      payoutAmount: currency(Number(payoutAmount)).format(),
      amountRequired: amountRequired.format(),
      type: productType,
    };
  }, [purchaseAmount, cashDeposit, tradeInAmount, payoutAmount, amountRequired, productType]);

  if (!isSuccess || !isApplicationQuoteSuccess) {
    return <PageLoader isLoading={true} />;
  }

  return (
    <PageContainer disableGutters={false}>
      <PageContent>
        <FormProvider {...methods}>
          <Stack spacing={2}>
            <QuoteResults
              isApplicationQuote
              quote={formState || quote}
              results={statelessQuote?.results || quote.results}
              isLoading={isLoadingQuote || isLoadingStatelessQuote}
              isForBusiness={quote.type === EnumsApplicationsProductType.ChattelMortgageSSA}
              error={error}
              onChange={handleChange}
              onClickResult={handleClickRowResult}
              generateQuotePdfDrawerProps={{ onSave: handleGeneratePdf }}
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
        isApplicationInvalidForUpdate={isLenderComparisonInvalid}
        selectedQuote={selectedQuote}
        preferenceFor={application?.complianceDocumentType ?? EnablementEnumsComplianceDocumentType.Cpdd}
        onSave={handleDrawerSave}
      />

      <ApplicationQuoteUpdateLoanDetailsDrawer
        lender={lender}
        isApplicationInvalidForUpdate={isLenderComparisonInvalid}
        selectedQuote={selectedQuote}
        onSave={handleDrawerSave}
      />

      <EditPurchasesPromptDialog
        open={isEditPurchasesPromptDialogOpen}
        purchaseRelevantValues={quotePurchaseValues}
        title={'Edit Purchases'}
        onClose={closeEditPurchasesPromptDialog}
        isForLenderComparison
      />
    </PageContainer>
  );
};
export default EditLenderComparison;
