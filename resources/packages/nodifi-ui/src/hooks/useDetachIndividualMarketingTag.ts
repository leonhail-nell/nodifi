import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseDetachIndividualMarketingTagRequest = {
  individual: string;
  marketingTag: string;
};

export const useDetachIndividualMarketingTag = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseDetachIndividualMarketingTagRequest>({
    mutationFn: ({ individual, marketingTag }: UseDetachIndividualMarketingTagRequest) =>
      clientApi.delete(`individuals/${individual}/marketing/tags/${marketingTag}`),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'marketing'] });
    },
  });
};
