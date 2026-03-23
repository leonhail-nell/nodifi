import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { LenderSubmissionDataWithResponseType } from '../../types';

type useSubmitToLenderRequest = {
  application?: string;
};

export const useSubmitToLender = () => {
  return useMutation<LenderSubmissionDataWithResponseType, AxiosError, useSubmitToLenderRequest>({
    mutationFn: ({ application }: useSubmitToLenderRequest) =>
      clientApi.post(`applications/${application}/enablement/submit-to-lender`),
  });
};
