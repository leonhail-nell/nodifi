import { StatementOfPositionFormSchemaType } from '@/components';
import { useHttpClientContext } from '@/providers';
import { transformStatementOfPosition } from '@/utils';
import { useQuery } from '@tanstack/react-query';

export const useStatementOfPosition = (data?: { input: StatementOfPositionFormSchemaType }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.StatementOfPosition.Data.Output>({
    queryKey: ['getStatementOfPosition', data?.input?.assets, data?.input?.liabilities],
    queryFn: () => {
      return client.post('calculators/statement-of-position', transformStatementOfPosition(data));
    },
    enabled: !!data?.input?.description,
    keepPreviousData: true,
  });
};
