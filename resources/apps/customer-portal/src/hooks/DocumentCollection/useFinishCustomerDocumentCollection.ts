import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';

type UseFinishCustomerDocumentCollectionRequest = {
  application: string;
  documentCollectionRequest: string;
};

export const useFinishCustomerDocumentCollection = () => {
  return useMutation<unknown, AxiosError, UseFinishCustomerDocumentCollectionRequest>({
    mutationFn: ({ application, documentCollectionRequest }) =>
      clientApi.post(`applications/${application}/customer/document-collection/${documentCollectionRequest}/finish`),
  });
};
