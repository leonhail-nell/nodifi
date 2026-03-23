import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useDeleteQuote = () => {
  return useMutation({
    mutationFn: (id?: string) => clientApi.delete(`quotes/${id}`),
  });
};
