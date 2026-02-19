import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseEnableIndividualIntroducerAccountRequest = {
  individual: string;
  introducer: string;
};

export const useEnableIndividualIntroducerAccount = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseEnableIndividualIntroducerAccountRequest>({
    mutationFn: ({ individual, introducer }: UseEnableIndividualIntroducerAccountRequest) =>
      clientApi.post(`individuals/${individual}/introducers/${introducer}/enable-account`),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'introducers'] });
    },
  });
};
