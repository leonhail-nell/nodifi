import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../providers';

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
      queryClient.invalidateQueries({ queryKey: ['account-settings', 'integrations'] });
    },
  });
};
