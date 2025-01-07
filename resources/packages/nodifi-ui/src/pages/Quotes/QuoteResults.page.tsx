import { GenerateQuotePdfDrawerProps, PageContainer, QuoteResults } from '@/components';
import { BrokerageMethods } from '@/constants';
import { useCreateQuote, useEditQuote, useGenerateQuotePdf, useGetQuote, useRunQuote } from '@/hooks';
import { QuoteFormSchemaType, quoteFormSchema } from '@/schemas';
import { transformQuoteForMutation } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const QuoteResultsPage = () => {
  const { id } = useParams();
  const [saved, setSaved] = useState(true);
  const [formState, setFormState] = useState<QuoteFormSchemaType | undefined>();
  const quote = useGetQuote(id, {
    enabled: saved,
  });
  const runQuote = useRunQuote(formState);
  const editQuote = useEditQuote();
  const createQuote = useCreateQuote();
  const navigate = useNavigate();
  const generateQuotePdf = useGenerateQuotePdf();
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
        preferredRate: '',
        brokerageMethod: BrokerageMethods.dollar,
        brokerageAmount: '',
      },
    },
    values: quote.isSuccess ? quote.data : undefined,
    mode: 'onChange',
  });

  const handleGeneratePdf: GenerateQuotePdfDrawerProps['onSave'] = useCallback(
    async (lenders: string[], _name, quoteId, data) => {
      if (saved && quoteId) {
        await generateQuotePdf.mutateAsync({ id: quoteId, lenders });
      } else if (data && id) {
        await editQuote.mutateAsync(transformQuoteForMutation({ ...data, id }));
        await generateQuotePdf.mutateAsync(
          { id, lenders },
          {
            onSuccess: () => setSaved(true),
          }
        );
      }
    },
    [id, saved, generateQuotePdf, editQuote]
  );

  const handleChange = useCallback(
    (quote: QuoteFormSchemaType) => {
      setSaved(false);
      setFormState(quote);
    },
    [setFormState]
  );

  const handleSave = useCallback(
    (quote: QuoteFormSchemaType) => {
      setFormState(quote);
      if (id) {
        editQuote.mutate(
          transformQuoteForMutation({
            ...quote,
            id: id,
          })
        );
      }
      setSaved(true);
    },
    [setFormState, setSaved, editQuote, id]
  );

  const handleSaveAs = useCallback(
    async (quote: QuoteFormSchemaType) => {
      setFormState({ ...quote, template: false });
      const response = await createQuote.mutateAsync(transformQuoteForMutation(quote));
      setSaved(true);
      navigate(`/quotes/${response.id}`);
    },
    [setFormState, setSaved, navigate, createQuote]
  );

  const handleProceedToApplication = useCallback(
    async (quote: QuoteFormSchemaType) => {
      if (saved) {
        if (quote) {
          navigate(`../applications/startapp/${quote.id}`);
          navigate(0);
        }
      } else {
        const quoteSetting = await createQuote.mutateAsync(transformQuoteForMutation(quote));

        if (quoteSetting) {
          navigate(`../applications/startapp/${quoteSetting.id}`);
          navigate(0);
        }
      }
    },
    [createQuote, navigate, saved]
  );

  return (
    <PageContainer>
      <FormProvider {...methods}>
        {quote.isSuccess && (
          <QuoteResults
            onChange={handleChange}
            quote={runQuote.data || quote.data}
            results={runQuote.data?.results || quote.data?.results}
            isLoading={saved ? quote.isLoading || editQuote.isLoading : runQuote.isFetching}
            isForBusiness={quote.data.type === 'business'}
            onProceedToApplication={handleProceedToApplication}
            generateQuotePdfDrawerProps={{ onSave: handleGeneratePdf }}
            saveQuoteDrawerProps={{ onSave: handleSave }}
            saveAsQuoteDrawerProps={{ onSave: handleSaveAs }}
            isSaved={saved}
          />
        )}
      </FormProvider>
    </PageContainer>
  );
};
