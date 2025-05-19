import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type useSubmitToLenderRequest = {
  application?: string;
};

export const useSubmitToLender = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application }: useSubmitToLenderRequest) =>
      clientApi.post(`applications/${application}/enablement/submit-to-lender`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
    },
    onError: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application, 'enablement', 'lender-submissions'] });
    },
  });
};
