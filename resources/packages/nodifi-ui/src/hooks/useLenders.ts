import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useLenders = ({ includeOther = false }: { includeOther?: boolean } = {}) => {
  const { client } = useHttpClientContext();

  return useQuery<App.Data.LenderData[]>({
    queryKey: ['lenders', { includeOther: includeOther }],
    queryFn: () => client.get('/lenders', undefined, { params: { includeOther } }),
  });
};
