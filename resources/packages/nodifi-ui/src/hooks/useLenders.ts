import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useLenders = ({ includeOther = false }: { includeOther?: boolean } = {}) => {
  return useQuery<App.Data.LenderData[]>({
    queryKey: ['lenders', { includeOther: includeOther }],
    queryFn: () => clientApi.get('/lenders', undefined, { params: { includeOther } }),
  });
};
