import { useMutation } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export interface GenerateAppFromSimpleKYCRequest {
  group: string;
}

export interface GenerateAppFromSimpleKYCData {
  id: string;
  name: string;
  links: unknown;
}
export interface GenerateAppFromSimpleKYCResponse {
  data: GenerateAppFromSimpleKYCData;
}

export const useGenerateAppFromSimpleKYC = (id: string) => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationKey: ['useGenerateAppFromSimpleKYC'],
    mutationFn: async (data: GenerateAppFromSimpleKYCRequest) =>
      client.post<GenerateAppFromSimpleKYCResponse, GenerateAppFromSimpleKYCRequest>(`kyc/${id}/applications`, data),
  });
};
