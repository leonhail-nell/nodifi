import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseToggleMarketingConsentRequest = {
  individual: string;
};

export const useToggleMarketingConsent = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseToggleMarketingConsentRequest>({
    mutationFn: ({ individual }: UseToggleMarketingConsentRequest) =>
      clientApi.post(`individuals/${individual}/marketing/toggle-consent`),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'marketing'] });
    },
  });
};
