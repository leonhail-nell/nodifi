import { StatementOfPositionFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { parseStatementOfPosition } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useStatementOfPosition = (data?: StatementOfPositionFormSchemaType) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.StatementOfPosition.Data.Output>({
    queryKey: ['getStatementOfPosition', data?.assets, data?.liabilities],
    queryFn: () => {
      return client.post('calculators/statement-of-position', parseStatementOfPosition(data));
    },
    enabled: !!data?.nameOfApplicant && !!data?.description,
    keepPreviousData: true,
  });
};
