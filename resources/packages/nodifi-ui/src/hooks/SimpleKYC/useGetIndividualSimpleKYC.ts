import { SimpleKYCData } from '@/pages/SimpleKYC';
import { useHttpClientContext } from '@/providers';
import { useQuery } from '@tanstack/react-query';

export interface GetIndividualSimpleKYCResponse {
  data: SimpleKYCData;
}

export const useGetIndividualSimpleKYC = (id: string, enabled: boolean) => {
  const { client } = useHttpClientContext();
  return useQuery<GetIndividualSimpleKYCResponse>({
    queryKey: ['getIndividualSimpleKYC', id],
    queryFn: () => client.get(`kyc/${id}`),
    enabled: !!id && !!enabled,
    refetchInterval: 20000,
  });
};
