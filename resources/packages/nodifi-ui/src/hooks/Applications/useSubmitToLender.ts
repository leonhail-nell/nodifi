import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { LenderSubmissionDataWithResponseType } from '../../types';

type useSubmitToLenderRequest = {
  application?: string;
};

export const useSubmitToLender = () => {
  const queryClient = useQueryClient();

  return useMutation<LenderSubmissionDataWithResponseType, AxiosError, useSubmitToLenderRequest>({
    mutationFn: ({ application }: useSubmitToLenderRequest) =>
      clientApi.post(`applications/${application}/enablement/submit-to-lender`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application] });
    },
    onError: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application, 'enablement', 'lender-submissions'] });
    },
  });
};
