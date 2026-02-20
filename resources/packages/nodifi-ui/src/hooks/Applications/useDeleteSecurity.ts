import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

type DeleteSecurityRequest = {
  application: string;
  security: string;
};

export const useDeleteSecurity = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, security }: DeleteSecurityRequest) =>
      clientApi.delete(`applications/${application}/enablement/securities/${security}`),
    onSuccess: (_, { application }) => {
      queryClient.resetQueries({ queryKey: ['applications', application] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'deal-summary'] });
      queryClient.invalidateQueries({ queryKey: ['deals', application, 'opportunity-summary'] });
    },
  });
};
