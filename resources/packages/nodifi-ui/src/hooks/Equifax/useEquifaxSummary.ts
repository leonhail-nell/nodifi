import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

type EquifaxSummaryRequest = {
  dateFrom: string;
  dateTo: string;
};

export const useEquifaxSummary = (filters?: EquifaxSummaryRequest) => {
  return useQuery<App.Equifax.ReportSummary.Data.ReportSummaryData>({
    queryKey: ['equifax', 'summary', filters],
    queryFn: () => clientApi.get(`equifax/summary`, filters),
  });
};
