import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseResendIndividualIntroducerInviteRequest = {
  individual: string;
  introducer: string;
};

export const useResendIndividualIntroducerInvite = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseResendIndividualIntroducerInviteRequest>({
    mutationFn: ({ individual, introducer }: UseResendIndividualIntroducerInviteRequest) =>
      clientApi.post(`individuals/${individual}/introducers/${introducer}/resend-invite`),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'introducers'] });
    },
  });
};
