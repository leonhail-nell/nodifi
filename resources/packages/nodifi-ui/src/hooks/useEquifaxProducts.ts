import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';

export const useEquifaxProducts = (enabled: boolean = true) => {
  return useQuery<App.Equifax.Data.ProductData[]>({
    queryKey: ['equifax', 'products'],
    queryFn: () => clientApi.get('equifax/products'),
    enabled: !!enabled,
  });
};
