import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { EditBidSecondaryLenderFormSchemaType } from '../../schemas';

const transformResponse = (
  data: App.Enablement.Data.Responses.BidSecondaryLenderData
): EditBidSecondaryLenderFormSchemaType => {
  return {
    requiredLoanAmount: data?.requiredLoanAmount?.value ?? '',
    lender: data?.lender?.id.toString() || null,
    loanTerm: data?.loanTerm ? String(data.loanTerm) : null,
    balloon: data?.balloon?.value ?? '',
    customerRate: data?.customerRate ?? '',
    baseRate: data?.baseRate ?? '',
    brokerage: data?.brokerageIncGst?.value ?? '',
    paymentTerms: data?.paymentTerms ?? null,
    monthlyAccountFees: data?.monthlyAccountKeepingFee?.value ?? '',
    monthlyRepayment: data?.monthlyRepayment?.value ?? '',
    originationFee: data?.originationFee?.value ?? '',
    establishmentFee: data?.establishmentFee?.value ?? '',
    riskFee: data?.riskFee?.value ?? '',
    ppsrFee: data?.ppsrFee?.value ?? '',
  };
};

export const useGetBidSecondaryLender = (application?: string, options?: { useErrorBoundary: boolean }) => {
  return useQuery({
    queryKey: ['applications', application, 'enablement', 'secondary-lender'],
    queryFn: () =>
      clientApi.get<App.Enablement.Data.Responses.BidSecondaryLenderData>(
        `applications/${application}/enablement/bid/secondary-lender`
      ),
    enabled: !!application,
    ...options,
    select: transformResponse,
  });
};
