import { useMutation, useQueryClient } from '@tanstack/react-query';
import { useHttpClientContext } from '../../../providers';
import { QueryKeys } from '../../../utils';

export interface DeleteAddressParams {
  application: string;
  person: string;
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
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.forms.people.index(application) });
    },
  });
};
