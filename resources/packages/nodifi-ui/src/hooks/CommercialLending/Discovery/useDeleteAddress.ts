import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

export interface DeleteAddressParams {
  application: string;
  person: string;
  occupancy?: string;
}

export const useDeleteAddress = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationKey: ['useDeleteAddress'],
    mutationFn: ({ application, person, occupancy }: DeleteAddressParams) =>
      clientApi.delete(`applications/${application}/forms/people/${person}/addresses/${occupancy}`),
    onSuccess: (_, { application }) => {
      queryClient.invalidateQueries({ queryKey: queryKeys.applications.forms.people.index(application) });
    },
  });
};
