import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseCreateIndividualIntroducerAccountRequest = {
  individual: string;
  introducer: string;
};

export const useCreateIndividualIntroducerAccount = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseCreateIndividualIntroducerAccountRequest>({
    mutationFn: ({ individual, introducer }: UseCreateIndividualIntroducerAccountRequest) =>
      clientApi.post(`individuals/${individual}/introducers/${introducer}/create-account`),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'introducers'] });
    },
  });
};
