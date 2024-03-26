import { CopyExistingAddressDrawerSchemaType } from '@/components/Blocks/People/AddressHistory/CopyExistingAddressDrawer/CopyExistingAddressDrawer.schema';
import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface CopyExistingAddressParams {
  application?: string;
  people?: string;
  data?: CopyExistingAddressDrawerSchemaType;
}

export const useCopyExistingAddress = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, people, data }: CopyExistingAddressParams) =>
      client.post(`applications/${application}/forms/people/${people}/copy-address`, data),
    onSuccess: () => queryClient.invalidateQueries({ queryKey: ['useAddresses'] }),
  });
};
