import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../providers';

export const useEquifaxProducts = () => {
  const { client } = useHttpClientContext();

  return useQuery<App.Equifax.Data.ProductData[]>({
    queryKey: ['equifax', 'products'],
    queryFn: () => client.get('equifax/products'),
  });
};
