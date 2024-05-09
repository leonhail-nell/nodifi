import { useHttpClientContext } from '@/providers';
import { EditAddressDrawerSchemaType } from '@/schemas';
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
