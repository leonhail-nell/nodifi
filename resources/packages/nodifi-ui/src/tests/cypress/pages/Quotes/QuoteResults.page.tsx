import { zodResolver } from '@hookform/resolvers/zod';
import Delete from '@mui/icons-material/Delete';
import {
  EnumsApplicationsProductType,
  EnumsFinancialMethod,
  NodifiEnumValuesIncomeVerificationMethod,
} from '@nodifi/types';
import { getServerError } from '@nodifi/utils';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';
import {
  DeleteDialog,
  GenerateQuotePdfDrawerProps,
  PageActions,
  PageContainer,
  PageContent,
  QuoteResults,
} from '../../../../components';
import { BrokerageMethods, Modal } from '../../../../constants';
import {
  useDeleteQuote,
  useEditQuote,
  useGenerateQuotePdf,
  useGetQuote,
  useModal,
  useRunQuote,
} from '../../../../hooks';
import { useNotifications } from '../../../../providers';
import { QuoteFormSchemaType, quoteFormSchema } from '../../../../schemas';
import { transformQuoteForMutation } from '../../../../utils';

export const QuoteResultsPage = () => {
  const { id } = useParams();
  const { addNotification } = useNotifications();
  const { mutate: deleteQuote, isLoading: deleteQuoteIsLoading } = useDeleteQuote();
  const [saved, setSaved] = useState(true);
  const [formState, setFormState] = useState<QuoteFormSchemaType | undefined>();
  const { data, isSuccess, isLoading } = useGetQuote(id, {
    enabled: saved,
  });
  const { data: runQuote, isFetching: runQuoteisFetching, error: runQuoteError } = useRunQuote(formState);
  const { mutate: saveQuote, isLoading: saveQuoteLoading } = useEditQuote();
  const navigate = useNavigate();
  const { mutate: generateQuotePdf, isLoading: isGeneratingPdf } = useGenerateQuotePdf();
  const [openDeleteModal, closeDeleteModal, isOpen] = useModal(Modal.DeleteDialog);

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
        balloon: {
          amount: undefined,
          method: EnumsFinancialMethod.Dollar,
          percentage: undefined,
        },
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
        incomeVerificationMethod: NodifiEnumValuesIncomeVerificationMethod.FullDocumentation,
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
        preferredRate: '',
        brokerageMethod: BrokerageMethods.dollar,
        brokerageAmount: '',
      },
    },
    values: isSuccess ? data : undefined,
    mode: 'onChange',
  });

  const { handleSubmit } = methods;

  const handleGeneratePdf: GenerateQuotePdfDrawerProps['onSave'] = useCallback(
    async (lenders: string[], _name, quoteId, data) => {
      if (saved && quoteId) {
        await generateQuotePdf({ id: quoteId, lenders });
      } else if (data && id) {
        await saveQuote(transformQuoteForMutation({ ...data, id }));
        await generateQuotePdf(
          { id, lenders },
          {
            onSuccess: () => setSaved(true),
          }
        );
      }
    },
    [id, saved, generateQuotePdf, saveQuote]
  );

  const handleChange = useCallback(
    (quote: QuoteFormSchemaType) => {
      setSaved(false);
      setFormState(quote);
    },
    [setFormState]
  );

  const handleSave = useCallback(() => {
    if (!id) {
      addNotification({
        severity: 'error',
        description: 'Failed to update lender comparison.',
      });

      return;
    }

    handleSubmit(
      (data) => {
        saveQuote(
          transformQuoteForMutation({
            ...data,
            id: id,
          }),
          {
            onSuccess: () =>
              addNotification({
                severity: 'success',
                description: 'Lender comparison updated.',
              }),
          }
        );
      },
      (errors) => console.error('Form errors: ', errors)
    )();
    setSaved(true);
  }, [setSaved, saveQuote, id, handleSubmit, addNotification]);

  const handleDelete = useCallback(() => {
    if (!id) {
      addNotification({
        severity: 'error',
        description: 'Failed to delete lender comparison.',
      });

      return;
    }

    deleteQuote(id, {
      onSuccess: () => {
        navigate('../');
        addNotification({
          severity: 'success',
          description: 'Lender comparison deleted.',
        });
      },
      onError: () => {
        closeDeleteModal();
        addNotification({
          severity: 'error',
          description: 'Failed to delete lender comparison.',
        });
      },
    });
  }, [id, deleteQuote, addNotification, closeDeleteModal, navigate]);

  return (
    <PageContainer disableGutters={false}>
      <PageContent>
        <FormProvider {...methods}>
          {isSuccess && (
            <QuoteResults
              onChange={handleChange}
              quote={runQuote || data}
              results={runQuote?.results || data?.results}
              isLoading={saved ? isLoading || saveQuoteLoading : runQuoteisFetching}
              isForBusiness={data.type === EnumsApplicationsProductType.ChattelMortgageSSA}
              error={getServerError(runQuoteError)}
              generateQuotePdfDrawerProps={{ onSave: handleGeneratePdf }}
            />
          )}
        </FormProvider>
      </PageContent>

      <PageActions
        primaryAction={{
          text: 'Save',
          onClick: handleSave,
          buttonProps: {
            loading: saveQuoteLoading || isGeneratingPdf,
          },
        }}
        secondaryAction={{
          text: 'Cancel',
          onClick: () => navigate('../'),
          buttonProps: {
            disabled: saveQuoteLoading || isGeneratingPdf,
          },
        }}
        {...(id && {
          tertiaryAction: {
            text: 'Delete',
            onClick: openDeleteModal,
            buttonProps: {
              variant: 'text',
              color: 'error',
              disabled: saveQuoteLoading || isGeneratingPdf,
            },
            icon: Delete,
          },
        })}
      />
      <DeleteDialog
        title="Delete"
        open={!!isOpen}
        description="Are you sure you want to delete this lender comparison?"
        isLoading={deleteQuoteIsLoading}
        onDelete={handleDelete}
        onClose={() => closeDeleteModal()}
        onCancel={() => closeDeleteModal()}
      />
    </PageContainer>
  );
};
