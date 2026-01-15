import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface useGetDealEnquirySummaryProps {
  guid?: string;
}

export const useGetDealEnquirySummary = ({ guid }: useGetDealEnquirySummaryProps) => {
  return useQuery<App.Crm.Deals.Data.Responses.EnquirySummaryData>({
    queryKey: ['deals', guid, 'enquiry-summary'],
    queryFn: () => clientApi.get(`deals/${guid}/enquiry-summary`),
  });
};
