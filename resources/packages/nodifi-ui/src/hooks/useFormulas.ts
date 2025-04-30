import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useFormulas = () => {
  return useQuery<App.Data.FormulaData[]>({
    queryKey: ['formulas'],
    queryFn: () => clientApi.get('formulas'),
    placeholderData: [],
  });
};
