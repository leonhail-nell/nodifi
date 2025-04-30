import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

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
  return useMutation({
    mutationKey: ['useGenerateAppFromSimpleKYC'],
    mutationFn: async (data: GenerateAppFromSimpleKYCRequest) =>
      clientApi.post<GenerateAppFromSimpleKYCResponse, GenerateAppFromSimpleKYCRequest>(`kyc/${id}/applications`, data),
  });
};
