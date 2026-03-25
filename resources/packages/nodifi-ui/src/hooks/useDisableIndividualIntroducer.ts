import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseDisableIndividualIntroducerRequest = {
  individual: string;
  introducer: string;
};

export const useDisableIndividualIntroducer = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseDisableIndividualIntroducerRequest>({
    mutationFn: ({ individual, introducer }: UseDisableIndividualIntroducerRequest) =>
      clientApi.post(`individuals/${individual}/introducers/${introducer}/disable-introducer`),
  });
};
