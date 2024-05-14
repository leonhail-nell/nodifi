import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useExpenses = (application?: string) => {
  const { client } = useHttpClientContext();

  return useQuery<
    {
      name: string;
      type: string;
      paymentAmount: string;
      paymentFrequency: string;
      monthlyAmount: string;
    }[]
  >({
    queryKey: ['useExpenses', application],
    queryFn: () => client.get(`expenses/${application}`),
    enabled: !!application,
  });
};
