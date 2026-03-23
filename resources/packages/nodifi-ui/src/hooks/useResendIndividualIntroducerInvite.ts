import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseResendIndividualIntroducerInviteRequest = {
  individual: string;
  introducer: string;
};

export const useResendIndividualIntroducerInvite = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseResendIndividualIntroducerInviteRequest>({
    mutationFn: ({ individual, introducer }: UseResendIndividualIntroducerInviteRequest) =>
      clientApi.post(`individuals/${individual}/introducers/${introducer}/resend-invite`),
  });
};
