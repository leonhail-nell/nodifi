import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface DeleteConnectorsParam {
  connectorId?: number;
}

export const useDeleteConnectors = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteConnectors'],
    mutationFn: ({ connectorId }: DeleteConnectorsParam) =>
      client.delete(`account-settings/integrations/${connectorId}`),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['getConnectors'] }),
  });
};
