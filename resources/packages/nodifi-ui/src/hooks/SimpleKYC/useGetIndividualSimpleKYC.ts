import { clientApi } from '@nodifi/client-api';
import { useQuery } from '@tanstack/react-query';
import { SimpleKYCData } from '../../types';

export interface GetIndividualSimpleKYCResponse {
  data: SimpleKYCData;
}

export const useGetIndividualSimpleKYC = (id: string, enabled: boolean) => {
  return useQuery<GetIndividualSimpleKYCResponse>({
    queryKey: ['kyc', id],
    queryFn: () => clientApi.get(`kyc/${id}`),
    enabled: !!id && !!enabled,
    refetchInterval: 20000,
  });
};
