import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseCreateIndividualIntroducerAccountRequest = {
  individual: string;
  introducer: string;
};

export const useCreateIndividualIntroducerAccount = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseCreateIndividualIntroducerAccountRequest>({
    mutationFn: ({ individual, introducer }: UseCreateIndividualIntroducerAccountRequest) =>
      clientApi.post(`individuals/${individual}/introducers/${introducer}/create-account`),
  });
};
