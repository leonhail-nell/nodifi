import { clientApi } from '@nodifi/client-api';
import { queryKeys } from '@nodifi/utils';
import { useMutation, useQueryClient } from '@tanstack/react-query';
import { EditAddressDrawerSchemaType } from '../../../schemas';

type UpdateAddressRequest = {
  application: string;
  people: string;
  occupancy: string;
  data?: EditAddressDrawerSchemaType;
};

export const useUpdateAddress = () => {
  const queryClient = useQueryClient();

  return useMutation({
    mutationFn: ({ application, people, occupancy, data }: UpdateAddressRequest) =>
      clientApi.patch(`applications/${application}/forms/people/${people}/addresses/${occupancy}`, data),
    onSuccess: (_, { application, people, occupancy }) => {
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.show(application, people),
      });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.address(application, occupancy),
      });
      queryClient.invalidateQueries({
        queryKey: queryKeys.applications.forms.people.expensesAccommodation(application, people),
      });
    },
  });
};
