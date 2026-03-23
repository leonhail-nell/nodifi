import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseEnableIndividualIntroducerAccountRequest = {
  individual: string;
  introducer: string;
};

export const useEnableIndividualIntroducerAccount = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseEnableIndividualIntroducerAccountRequest>({
    mutationFn: ({ individual, introducer }: UseEnableIndividualIntroducerAccountRequest) =>
      clientApi.post(`individuals/${individual}/introducers/${introducer}/enable-account`),
  });
};
