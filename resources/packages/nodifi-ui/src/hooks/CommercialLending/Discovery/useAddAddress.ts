import { useHttpClientContext } from '@/providers';
import { EditAddressDrawerSchemaType } from '@/schemas';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export const useAddAddress = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({
      application,
      people,
      data,
    }: {
      application?: string;
      people?: string;
      occupancy?: string;
      data?: EditAddressDrawerSchemaType;
    }) => client.post(`applications/${application}/forms/people/${people}/addresses`, { ...data }),
    onSuccess: (_, { application, people }) => {
      queryClient.invalidateQueries({
        queryKey: ['applications', application, 'forms', 'people', people],
      });
    },
  });
};
