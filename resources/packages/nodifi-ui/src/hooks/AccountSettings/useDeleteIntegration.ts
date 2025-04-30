import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteIntegration = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteIntegration'],
    mutationFn: (connectorType: string) => clientApi.delete(`account-settings/integrations/${connectorType}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['account-settings', 'integrations'] });
    },
  });
};
