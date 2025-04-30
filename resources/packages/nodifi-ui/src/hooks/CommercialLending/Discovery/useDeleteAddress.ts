import { clientApi } from '@nodifi/client-api';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { QueryKeys } from '../../../utils';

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
      queryClient.invalidateQueries({ queryKey: QueryKeys.applications.forms.people.index(application) });
    },
  });
};
