import { clientApi } from '@nodifi/client-api';
import { TypeOfDocumentCollectionEnumsDocumentType } from '@nodifi/types';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { useState } from 'react';

type UseUploadCustomerDocumentCollectionDocumentRequest = {
  application: string;
  documentCollectionRequest: string;
  data: {
    type: TypeOfDocumentCollectionEnumsDocumentType;
    file: File;
    isTermsAccepted: boolean;
    name?: string;
    personId?: string;
    businessId?: string;
  };
};

export const useUploadCustomerDocumentCollectionDocument = () => {
  const [progress, setProgress] = useState(0);

  const mutation = useMutation<unknown, AxiosError, UseUploadCustomerDocumentCollectionDocumentRequest>({
    mutationFn: ({ application, documentCollectionRequest, data }) =>
      clientApi.post(
        `applications/${application}/customer/document-collection/${documentCollectionRequest}/upload`,
        data,
        {
          headers: { 'Content-Type': 'multipart/form-data' },
          onUploadProgress: (event) => {
            setProgress(Math.round((event.loaded * 100) / (event.total ?? 0)));
          },
        }
      ),
  });

  return { ...mutation, progress };
};
