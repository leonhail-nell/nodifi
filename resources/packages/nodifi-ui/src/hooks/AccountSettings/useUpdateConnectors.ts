import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface UpdateConnectorsParam {
  connectorId?: number;
  data: {
    'connector-type'?: string;
    settings: { [key: string]: string };
    users: number[];
  };
}

export const useUpdateConnectors = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useUpdateConnectors'],
    mutationFn: (request: UpdateConnectorsParam) =>
      client.put(`account-settings/integrations/${request.connectorId}`, request.data),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['getConnectors'] }),
  });
};
