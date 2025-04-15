import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export interface CreateQuoteRequest {
  id?: string;
  loanProduct?: string;
  name?: string;
  description?: string;
  assetType?: string;
  subAssetType?: string;
  saleType?: string;
  assetCondition?: string;
  nvic?: string;
  assetYear?: string;
  purchasePrice?: number;
  deposit?: number;
  tradeInValue?: number;
  payoutAmount?: number;
  amountRequired?: number;
  balloonRequested?: number;
  termRequested?: string;
  paymentTerms?: string;
  dateOfBirth?: string;
  employmentStatus?: string;
  businessIncomeVerificationMethod?: string;
  residentialStatus?: string;
  propertyOwner?: boolean;
  creditStatus?: string;
  previouslyBankrupt?: boolean;
  creditScore?: string;
  gstRegisteredTerm?: string;
  abnRegisteredTerm?: string;
  requestedBrokerFee?: string;
  brokerageAmount?: number;
  customerDiscountRate?: string;
  preferredRate?: string;
  template?: boolean;
  brokerageMethod?: string;
  electricVehicle?: string;
}

export const useCreateQuote = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['createQuote'],
    mutationFn: async (data: CreateQuoteRequest) =>
      client.post<App.Data.Quotes.QuoteSettingData, CreateQuoteRequest>(`quotes`, data),
    onSuccess: () => queryClient.resetQueries({ queryKey: ['quotes'] }),
  });
};
