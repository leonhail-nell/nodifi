import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { BidDocumentEditorFormSchemaType } from '../../schemas';
import { ValidationErrorResponse } from '../../types';

type UseSendBidRequest = {
  application?: string;
  data: BidDocumentEditorFormSchemaType;
};

export const useSendBid = () => {
  return useMutation<App.Data.FileDownloadData, AxiosError<ValidationErrorResponse>, UseSendBidRequest>({
    mutationFn: ({ application, data }: UseSendBidRequest) => {
      return clientApi.post(`applications/${application}/enablement/bid/send`, data);
    },
    onSuccess: (data) => {
      if (!data.uri) return;
      window.open(data.uri, '_tab');
    },
  });
};
