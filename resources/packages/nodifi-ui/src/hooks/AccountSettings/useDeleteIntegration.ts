import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useDeleteIntegration = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteIntegration'],
    mutationFn: (connectorType: string) => client.delete(`account-settings/integrations/${connectorType}`),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useGetIntegrations'] });
      queryClient.resetQueries({ queryKey: ['useGetIntegration'] });
    },
  });
};
