import { clientApi } from '@nodifi/client-api';
import { keepPreviousData, useQuery } from '@tanstack/react-query';
import { StatementOfPositionFormSchemaType } from '../../schemas';

export const useStatementOfPosition = (data?: { input: StatementOfPositionFormSchemaType }) => {
  return useQuery<App.Calculators.StatementsOfPosition.Data.Output>({
    queryKey: ['calculators', 'statement-of-position', data],
    queryFn: () => {
      return clientApi.post('calculators/statement-of-position', data?.input);
    },
    placeholderData: keepPreviousData,
  });
};
