import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface SaveIntegrationParameters {
  connectorType: string;
  settings: { [key: string]: string };
}

export const useSaveIntegration = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useSaveIntegration'],
    mutationFn: (data: SaveIntegrationParameters) =>
      client.patch(`account-settings/integrations/${data.connectorType}`, data.settings),
    onSuccess: () => {
      queryClient.resetQueries({ queryKey: ['useGetIntegrations'] });
      queryClient.resetQueries({ queryKey: ['useGetIntegration'] });
    },
  });
};
