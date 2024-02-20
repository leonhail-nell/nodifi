import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export const useExpenses = (applicationGuid: string) => {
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
    queryKey: ['getReferences', applicationGuid],
    queryFn: () => client.get(`expenses/${applicationGuid}`),
  });
};
