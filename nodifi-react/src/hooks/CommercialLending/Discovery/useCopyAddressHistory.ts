import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface CopyAddressHistoryParams {
  application?: string;
  people?: string;
  personId?: string;
}

export const useCopyAddressHistory = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, people, personId }: CopyAddressHistoryParams) =>
      client.post(`applications/${application}/forms/people/${people}/copy-address-history`, { personId }),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['getPersonAddresses'] }),
  });
};
