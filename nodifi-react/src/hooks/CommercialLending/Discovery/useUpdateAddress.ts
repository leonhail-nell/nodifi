import { EditAddressDrawerSchemaType } from '@/components/Blocks/People/AddressHistory/EditAddressDrawer/EditAddressDrawer.schema';
import { useHttpClientContext } from '@/providers';
import { useMutation } from '@tanstack/react-query';

export const useUpdateAddress = () => {
  const { client } = useHttpClientContext();

  return useMutation({
    mutationFn: ({
      application,
      people,
      occupancy,
      data,
    }: {
      application?: string;
      people?: string;
      occupancy?: string;
      data?: EditAddressDrawerSchemaType;
    }) => client.patch(`applications/${application}/forms/people/${people}/addresses/${occupancy}`, { ...data }),
  });
};
