import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';
import { SimpleKYCData } from '../../types';

export interface GenerateSimpleKYCRequest {
  entity: string;
  abn: string;
  acn: string;
  source: string;
}

export interface GenerateSimpleKYCResponse {
  data: SimpleKYCData;
}

export const useGenerateSimpleKYC = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['generateSimpleKYC'],
    mutationFn: async (data: GenerateSimpleKYCRequest) =>
      client.post<GenerateSimpleKYCResponse, GenerateSimpleKYCRequest>('kyc', data),
  });
};
