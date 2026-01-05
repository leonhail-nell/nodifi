import { clientApi } from '@nodifi/client-api';
import { TypeOfEnumsReferralHubsReferralHubLoanType } from '@nodifi/types';
import { usePaginatedInfiniteScroll } from '../usePaginatedInfiniteScroll';

interface UseGetReferralHubsProps {
  loanType?: TypeOfEnumsReferralHubsReferralHubLoanType;
  perPage?: number;
  hasAgreement?: boolean;
  loanTypes?: Array<TypeOfEnumsReferralHubsReferralHubLoanType>;
  name?: string;
}

export const useGetReferralHubs = ({ loanType, hasAgreement, perPage, loanTypes, name }: UseGetReferralHubsProps) => {
  return usePaginatedInfiniteScroll<App.ReferralHubs.Data.ReferralHubData>({
    queryKey: ['referral-hubs', perPage, loanType, hasAgreement, loanTypes, name],
    queryFn: ({ pageParam }) =>
      clientApi.get('referral-hubs', {
        page: pageParam,
        per_page: perPage,
        loan_type: loanType,
        has_agreement: hasAgreement,
        loan_types: loanTypes,
        name: name,
      }),
    initialPageParam: 1,
  });
};
