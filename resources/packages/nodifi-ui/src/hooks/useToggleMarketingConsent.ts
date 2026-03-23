import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseToggleMarketingConsentRequest = {
  individual: string;
};

export const useToggleMarketingConsent = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseToggleMarketingConsentRequest>({
    mutationFn: ({ individual }: UseToggleMarketingConsentRequest) =>
      clientApi.post(`individuals/${individual}/marketing/toggle-consent`),
  });
};
