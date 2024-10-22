import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useEquifaxProducts = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Equifax.Data.ProductData[]>({
    queryKey: ['equifax', 'products'],
    queryFn: () => client.get('equifax/products'),
  });
};
