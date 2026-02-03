import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

interface UseDealSummaryProps {
  application?: string;
}

export const useDealSummary = ({ application }: UseDealSummaryProps) => {
  return useQuery<App.Crm.Deals.Data.Responses.DealSummaryData>({
    queryKey: ['deals', application, 'deal-summary'],
    queryFn: () => clientApi.get(`deals/${application}/deal-summary`),
    enabled: !!application,
  });
};
