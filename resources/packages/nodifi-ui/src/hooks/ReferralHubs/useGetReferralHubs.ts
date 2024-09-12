import { usePaginatedInfiniteScroll } from '@/hooks';
import { useHttpClientContext } from '@/providers';
import { TypeOfEnumsReferralHubsReferralHubLoanType } from '@/types/enums';

export interface UseGetReferralHubsProps {
  loanType?: TypeOfEnumsReferralHubsReferralHubLoanType;
  perPage?: number;
  hasAgreement?: boolean;
  loanTypes?: Array<TypeOfEnumsReferralHubsReferralHubLoanType>;
  name?: string;
}

export const useGetReferralHubs = ({ loanType, hasAgreement, perPage, loanTypes, name }: UseGetReferralHubsProps) => {
  const { client } = useHttpClientContext();

  return usePaginatedInfiniteScroll<App.ReferralHubs.Data.ReferralHubData>({
    queryKey: ['useInfiniteReferralHubs', perPage, loanType, hasAgreement, loanTypes, name],
    queryFn: ({ pageParam = 1 }) =>
      client.get('referral-hubs', {
        page: pageParam,
        per_page: perPage,
        loan_type: loanType,
        has_agreement: hasAgreement,
        loan_types: loanTypes,
        name: name,
      }),
  });
};
