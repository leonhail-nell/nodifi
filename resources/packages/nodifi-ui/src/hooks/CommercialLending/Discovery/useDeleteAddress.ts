import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';

interface DeleteAddressParams {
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
    onSuccess: (_, { application, person, occupancy }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.addressesIndex(application, person),
      });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.address(application, occupancy ?? ''),
      });
    },
  });
};
