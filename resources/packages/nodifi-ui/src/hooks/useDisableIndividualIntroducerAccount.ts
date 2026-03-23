import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseDisableIndividualIntroducerAccountRequest = {
  individual: string;
  introducer: string;
};

export const useDisableIndividualIntroducerAccount = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseDisableIndividualIntroducerAccountRequest>({
    mutationFn: ({ individual, introducer }: UseDisableIndividualIntroducerAccountRequest) =>
      clientApi.post(`individuals/${individual}/introducers/${introducer}/disable-account`),
  });
};
