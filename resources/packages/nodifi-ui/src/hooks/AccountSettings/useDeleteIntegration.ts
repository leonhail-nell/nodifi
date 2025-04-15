import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

export const useDeleteIntegration = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteIntegration'],
    mutationFn: (connectorType: string) => client.delete(`account-settings/integrations/${connectorType}`),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['account-settings', 'integrations'] });
    },
  });
};
