import { FinancialScorecardFormSchemaType } from '@/components/FinancialScorecard/FinancialScorecard.schema';
import { useHttpClientContext } from '@/providers';
import { ScorecardData } from '@/types';
import { useQuery } from '@tanstack/react-query';

export const useFinancialScorecard = (data?: FinancialScorecardFormSchemaType) => {
  const { client } = useHttpClientContext();

  return useQuery<ScorecardData>({
    queryKey: ['getFinancialScorecard', data?.periods],
    queryFn: () => {
      return client.post('calculators/financial-scorecard', data);
    },
    enabled: !!data?.description && !!data?.periodType && !!data?.numberOfPeriods && !!data.toYear,
    keepPreviousData: true,
  });
};
