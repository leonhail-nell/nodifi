import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { StatementOfPositionFormSchemaType } from '../../schemas';

export const useStatementOfPosition = (data?: { input: StatementOfPositionFormSchemaType }) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Calculators.StatementsOfPosition.Data.Output>({
    queryKey: ['calculators', 'statement-of-position', data],
    queryFn: () => {
      return client.post('calculators/statement-of-position', data?.input);
    },
    keepPreviousData: true,
  });
};
