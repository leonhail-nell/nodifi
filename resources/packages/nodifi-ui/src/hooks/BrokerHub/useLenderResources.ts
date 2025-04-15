import {
  TypeOfNodifiBrokerBibleEnumsApplicantType,
  TypeOfNodifiBrokerBibleEnumsCategory,
  TypeOfNodifiBrokerBibleEnumsIndustry,
  TypeOfNodifiBrokerBibleEnumsLoanType,
} from '@nodifi/types';
import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { LenderResource } from '../../types';

export interface LenderResourcesQuery {
  type?: 'knowledge' | 'lender_hub';
  loanType?: TypeOfNodifiBrokerBibleEnumsLoanType | null;
  applicantType?: TypeOfNodifiBrokerBibleEnumsApplicantType | null;
  classification?: TypeOfNodifiBrokerBibleEnumsCategory | null;
  industry?: TypeOfNodifiBrokerBibleEnumsIndustry | null;
}

export const useLenderResources = ({
  type,
  applicantType,
  loanType,
  classification,
  industry,
}: LenderResourcesQuery) => {
  const { client } = useHttpClientContext();

  return useQuery<{ data: LenderResource[] }>({
    queryKey: ['lender-resources', 'broker-bible', type, applicantType, loanType, classification, industry],
    queryFn: () =>
      client.get('lender-resources/broker-bible', {
        for: type,
        applicant_type: applicantType,
        loan_type: loanType,
        classification: classification,
        industry: industry,
      }),
    keepPreviousData: true,
  });
};
