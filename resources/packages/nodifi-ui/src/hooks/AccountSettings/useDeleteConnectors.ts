import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface DeleteConnectorsParam {
  connector?: string;
}

export const useDeleteConnectors = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteConnectors'],
    mutationFn: ({ connector }: DeleteConnectorsParam) => client.delete(`account-settings/integrations/${connector}`),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useGetIntegrations'] }),
  });
};
