import { QuoteResults } from '@/components';
import { BrokerageMethods } from '@/constants';
import { useCreateQuote, useEditQuote, useGenerateQuotePdf, useGetQuote, useRunQuote } from '@/hooks';
import { QuoteFormSchemaType, quoteFormSchema } from '@/pages';
import { transformQuoteForMutation } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Container } from '@mui/material';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useNavigate, useParams } from 'react-router-dom';

export const QuoteResultsPage = () => {
  // Hooks
  const { id } = useParams();
  const [saved, setSaved] = useState(true);
  const [formState, setFormState] = useState<QuoteFormSchemaType | undefined>();
  const quote = useGetQuote(Number(id), saved);
  const runQuote = useRunQuote(formState);
  const editQuote = useEditQuote();
  const createQuote = useCreateQuote();
  const navigate = useNavigate();
  const generateQuotePdf = useGenerateQuotePdf();
  // State
  const [isForBusiness] = useState<boolean>(false);
  const methods = useForm<QuoteFormSchemaType, QuoteFormSchemaType>({
    resolver: zodResolver(quoteFormSchema),
    defaultValues: {
      type: undefined,
      assetInformation: {
        assetType: undefined,
        assetSubtype: undefined,
        vendorType: undefined,
        assetCondition: undefined,
        vehicleKnown: undefined,
        nvic: undefined,
        yearOfManufacture: undefined,
      },
      loanRequirements: {
        isForBusiness: isForBusiness,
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
        isForBusiness: undefined,
        originationFee: '',
        customerRateReduction: '',
        preferredRate: '',
        brokerageMethod: BrokerageMethods.dollar,
        brokerageAmount: '',
      },
    },
    mode: 'onChange',
  });

  const handleGeneratePdf = useCallback(
    async (lenders: string[]) => {
      if (id) {
        await generateQuotePdf.mutateAsync({ id: Number(id), lenders });
      }
    },
    [id, generateQuotePdf]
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
      setFormState(undefined);
      if (id) {
        editQuote.mutate(
          transformQuoteForMutation({
            ...quote,
            id: Number(id),
          })
        );
      }
      setSaved(true);
    },
    [setFormState, setSaved, editQuote, id]
  );

  const handleSaveAs = useCallback(
    async (quote: QuoteFormSchemaType) => {
      const response = await createQuote.mutateAsync(transformQuoteForMutation(quote));

      navigate(`/quotes/${response.id}`);
    },
    [navigate, createQuote]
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
    <Container maxWidth={'xl'}>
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
            saveAsQuoteDrawerProps={{ onSaveAs: handleSaveAs }}
            isSaved={saved}
          />
        )}
      </FormProvider>
    </Container>
  );
};
