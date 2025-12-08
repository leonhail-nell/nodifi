import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useAvailableScorecards = (application?: string) => {
  return useQuery({
    queryKey: ['applications', application, 'forms', 'calculators', 'available-scorecards'],
    queryFn: (): Promise<App.Calculators.FinancialScorecards.Data.Responses.ScorecardData[]> =>
      clientApi.get(`applications/${application}/forms/calculators/available-scorecards`),
    enabled: !!application,
  });
};
