import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useLenders = ({ includeOther = false }: { includeOther?: boolean } = {}) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.LenderData[]>({
    queryKey: ['getLenders', { includeOther: includeOther }],
    queryFn: () => client.get('/lenders', undefined, { params: { includeOther } }),
  });
};
