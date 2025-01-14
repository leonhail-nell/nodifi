import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useFormulas = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.FormulaData[]>({
    queryKey: ['formulas'],
    queryFn: () => client.get('formulas'),
    placeholderData: [],
  });
};
