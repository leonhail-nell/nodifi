import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface UseEnquirySummaryProps {
  application?: string;
}

export const useEnquirySummary = ({ application }: UseEnquirySummaryProps) => {
  return useQuery<App.Crm.Deals.Data.Responses.EnquirySummaryData>({
    queryKey: ['deals', application, 'enquiry-summary'],
    queryFn: () => clientApi.get(`deals/${application}/enquiry-summary`),
  });
};
