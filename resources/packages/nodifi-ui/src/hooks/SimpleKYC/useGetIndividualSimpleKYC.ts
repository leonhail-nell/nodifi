import { useQuery } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { SimpleKYCData } from '../../types';

export interface GetIndividualSimpleKYCResponse {
  data: SimpleKYCData;
}

export const useGetIndividualSimpleKYC = (id: string, enabled: boolean) => {
  const { client } = useHttpClientContext();

  return useQuery<GetIndividualSimpleKYCResponse>({
    queryKey: ['kyc', id],
    queryFn: () => client.get(`kyc/${id}`),
    enabled: !!id && !!enabled,
    refetchInterval: 20000,
  });
};
