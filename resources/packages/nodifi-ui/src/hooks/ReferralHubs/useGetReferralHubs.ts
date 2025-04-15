import { TypeOfEnumsReferralHubsReferralHubLoanType } from '@nodifi/types';
import { useHttpClientContext } from '../../providers';
import { usePaginatedInfiniteScroll } from '../usePaginatedInfiniteScroll';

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
    queryKey: ['referral-hubs', perPage, loanType, hasAgreement, loanTypes, name],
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
