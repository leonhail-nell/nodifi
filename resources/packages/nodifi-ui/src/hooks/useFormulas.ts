import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useFormulas = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.FormulaData[]>({
    queryKey: ['formulas'],
    queryFn: () => client.get('formulas'),
    placeholderData: [],
  });
};
