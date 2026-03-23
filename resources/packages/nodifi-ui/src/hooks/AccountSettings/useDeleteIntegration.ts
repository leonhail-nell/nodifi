import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

export const useDeleteIntegration = () => {
  return useMutation({
    mutationKey: ['useDeleteIntegration'],
    mutationFn: (connectorType: string) => clientApi.delete(`account-settings/integrations/${connectorType}`),
  });
};
