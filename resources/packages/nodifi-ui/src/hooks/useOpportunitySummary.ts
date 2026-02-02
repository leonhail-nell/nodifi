import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface UseOpportunitySummaryProps {
  application?: string;
}

export const useOpportunitySummary = ({ application }: UseOpportunitySummaryProps) => {
  return useQuery<App.Crm.Deals.Data.Responses.OpportunitySummaryData>({
    queryKey: ['deals', application, 'opportunity-summary'],
    queryFn: () => clientApi.get(`deals/${application}/opportunity-summary`),
  });
};
