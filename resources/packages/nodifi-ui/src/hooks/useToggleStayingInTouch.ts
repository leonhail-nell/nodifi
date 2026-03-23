import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';
import { AxiosError } from 'axios';
import { ValidationErrorResponse } from '../types';

type UseToggleStayingInTouchRequest = {
  individual: string;
};

export const useToggleStayingInTouch = () => {
  return useMutation<unknown, AxiosError<ValidationErrorResponse>, UseToggleStayingInTouchRequest>({
    mutationFn: ({ individual }: UseToggleStayingInTouchRequest) =>
      clientApi.post(`individuals/${individual}/marketing/toggle-staying-in-touch`),
  });
};
