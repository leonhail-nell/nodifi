import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseUpdateIndividualIntroducerRequest = {
  individual: string;
  introducer: string;
  data: {
    introducer: boolean;
    introducerSupport: boolean;
    email?: string | null;
    phone?: string | null;
  };
};

export const useUpdateIndividualIntroducer = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseUpdateIndividualIntroducerRequest>({
    mutationFn: ({ individual, introducer, data }: UseUpdateIndividualIntroducerRequest) =>
      clientApi.patch(`individuals/${individual}/introducers/${introducer}`, data),
  });
};
