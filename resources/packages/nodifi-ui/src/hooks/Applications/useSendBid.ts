import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { useHttpClientContext } from '../../providers';
import { BidDocumentEditorFormSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

type UseSendBidRequest = {
  application?: string;
  data: BidDocumentEditorFormSchemaType;
};

export const useSendBid = () => {
  const { client } = useHttpClientContext();

  return useMutation<App.Data.FileDownloadData, AxiosError<ValidationErrorResponse>, UseSendBidRequest>({
    mutationFn: ({ application, data }: UseSendBidRequest) => {
      return client.post(`applications/${application}/enablement/bid/send`, data);
    },
    onSuccess: (data) => {
      if (!data.uri) return;
      window.open(data.uri, '_tab');
    },
  });
};
