import { useHttpClientContext } from '@/providers';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export interface DeleteAddressParams {
  application?: string;
  person?: string;
  occupancy?: string;
}

export const useDeleteAddress = () => {
  const { client } = useHttpClientContext();
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteAddress'],
    mutationFn: ({ application, person, occupancy }: DeleteAddressParams) =>
      client.delete(`applications/${application}/forms/people/${person}/addresses/${occupancy}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: ['applications', application, 'forms', 'people'] });
    },
  });
};
