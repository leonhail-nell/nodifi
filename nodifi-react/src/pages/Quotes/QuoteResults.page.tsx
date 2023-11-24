import { QuoteResults } from '@/components';
import { useEditQuote, useGenerateQuotePdf, useGetQuote } from '@/hooks';
import { QuoteFormSchemaType, quoteFormSchema } from '@/pages';
import { parseQuoteForMutation } from '@/utils';
import { zodResolver } from '@hookform/resolvers/zod';
import { Container } from '@mui/material';
import { debounce } from 'lodash';
import { useCallback, useState } from 'react';
import { FormProvider, useForm } from 'react-hook-form';
import { useParams } from 'react-router-dom';

export const QuoteResultsPage = () => {
  // Hooks
  const { id } = useParams();
  const quote = useGetQuote(Number(id));
  const editQuote = useEditQuote();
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
        isForBusiness: false,
        originationFee: '',
        customerRateReduction: '',
        preferredRate: '',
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

  const debounceEditQuote = useCallback(
    (quote: QuoteFormSchemaType) =>
      debounce(() => {
        editQuote.mutate(parseQuoteForMutation(quote));
      }, 600)(),
    [editQuote]
  );

  const handleChange = (quote: QuoteFormSchemaType) => {
    debounceEditQuote(quote);
  };

  return (
    <Container maxWidth={'xl'}>
      <FormProvider {...methods}>
        {quote.isSuccess && (
          <QuoteResults
            onChange={handleChange}
            quote={quote.data}
            results={quote.data?.results}
            isLoading={quote.isLoading || editQuote.isLoading}
            generateQuotePdfDrawerProps={{ onSave: handleGeneratePdf }}
            saveQuoteDrawerProps={{ onSave: handleChange }}
          />
        )}
      </FormProvider>
    </Container>
  );
};
