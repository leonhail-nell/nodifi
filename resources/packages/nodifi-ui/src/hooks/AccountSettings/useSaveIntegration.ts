import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface SaveIntegrationParameters {
  connectorType: string;
  settings: { [key: string]: string };
}

export const useSaveIntegration = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useSaveIntegration'],
    mutationFn: (data: SaveIntegrationParameters) =>
      clientApi.patch(`account-settings/integrations/${data.connectorType}`, data.settings),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['account-settings', 'integrations'] });
    },
  });
};
