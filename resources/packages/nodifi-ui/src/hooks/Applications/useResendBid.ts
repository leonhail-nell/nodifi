import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../../types';

type UseResendBidRequest = {
  application?: string;
};

export const useResendBid = () => {
  return useMutation<App.Data.FileDownloadData, AxiosError<ValidationErrorResponse>, UseResendBidRequest>({
    mutationKey: ['useResendBid'],
    mutationFn: ({ application }: UseResendBidRequest) => {
      return clientApi.post(`applications/${application}/enablement/bid/resend`);
    },
  });
};
