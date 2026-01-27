import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseToggleStayingInTouchRequest = {
  individual: string;
};

export const useToggleStayingInTouch = () => {
  const queryClient = useQueryClient();

  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseToggleStayingInTouchRequest>({
    mutationFn: ({ individual }: UseToggleStayingInTouchRequest) =>
      clientApi.post(`individuals/${individual}/marketing/toggle-staying-in-touch`),
    onSuccess: (_, { individual }) => {
      queryClient.invalidateQueries({ queryKey: ['individuals', individual, 'marketing'] });
    },
  });
};
