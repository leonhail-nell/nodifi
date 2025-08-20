import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';

type UseFinishDocumentCollectionRequest = {
  hashId: string;
};

export const useFinishDocumentCollection = () => {
  return useMutation<unknown, AxiosError, UseFinishDocumentCollectionRequest>({
    mutationFn: ({ hashId }) => clientApi.post(`document-collection/${hashId}/finish`),
  });
};
