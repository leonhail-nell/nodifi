import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface SaveIntegrationParameters {
  connectorType: string;
  settings: { [key: string]: string };
}

export const useSaveIntegration = () => {
  return useMutation({
    mutationKey: ['useSaveIntegration'],
    mutationFn: (data: SaveIntegrationParameters) =>
      clientApi.patch(`account-settings/integrations/${data.connectorType}`, data.settings),
  });
};
