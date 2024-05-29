import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface AddConnectorsParam {
  'connector-type'?: string;
  settings: { [key: string]: string };
  users?: string[];
}

export const useAddConnectors = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useAddConnectors'],
    mutationFn: (data: AddConnectorsParam) => client.post(`account-settings/integrations/add-connector`, data),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['getConnectors'] }),
  });
};
