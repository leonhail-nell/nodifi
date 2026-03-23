import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseAttachIndividualMarketingTagRequest = {
  individual: string;
  data: {
    id?: string;
    name?: string;
  };
};

export const useAttachIndividualMarketingTag = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseAttachIndividualMarketingTagRequest>({
    mutationFn: ({ individual, data }: UseAttachIndividualMarketingTagRequest) =>
      clientApi.post(`individuals/${individual}/marketing/tags`, data),
  });
};
