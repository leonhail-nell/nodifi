import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UpdateConnectorsParam {
  connector?: string;
  data: {
    settings: { [key: string]: string };
  };
}

export const useUpdateConnectors = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateConnectors'],
    mutationFn: (request: UpdateConnectorsParam) =>
      client.put(`account-settings/integrations/${request.connector}`, request.data),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useGetIntegrations'] }),
  });
};
