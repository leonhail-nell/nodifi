import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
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
  return useMutation({
    mutationKey: ['generateSimpleKYC'],
    mutationFn: async (data: GenerateSimpleKYCRequest) =>
      clientApi.post<GenerateSimpleKYCResponse, GenerateSimpleKYCRequest>('kyc', data),
  });
};
