import { clientApi } from '@nodifi/client-api';
import { useMutation } from '@tanstack/react-query';

interface DeleteAddressParams {
  application: string;
  person: string;
  occupancy?: string;
}

export const useDeleteAddress = () => {
  return useMutation({
    mutationKey: ['useDeleteAddress'],
    mutationFn: ({ application, person, occupancy }: DeleteAddressParams) =>
      clientApi.delete(`applications/${application}/forms/people/${person}/addresses/${occupancy}`),
  });
};
