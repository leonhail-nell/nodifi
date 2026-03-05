import { clientApi } from '@nodifi/client-api';
import { TypeOfEnumsFinancialMethod } from '@nodifi/types';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export interface CreateQuoteRequest {
  id?: string;
  application?: string;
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
  balloon: {
    amount: string;
    method: TypeOfEnumsFinancialMethod;
    percentage: string;
  };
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
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['createQuote'],
    mutationFn: async (data: CreateQuoteRequest) =>
      clientApi.post<App.Data.Quotes.QuoteSettingData, CreateQuoteRequest>(`quotes`, data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['quotes'] });
      queryClient.invalidateQueries({ queryKey: ['quotes-infinite'] });
    },
  });
};
